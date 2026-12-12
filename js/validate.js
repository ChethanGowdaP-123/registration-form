$(function () {
  // Helper: show / clear an error under a field
  function setError($input, msg) {
    $input.addClass("invalid").removeClass("valid")
          .closest(".field").find(".error").first().text(msg);
  }
  function setOk($input) {
    $input.removeClass("invalid").addClass("valid")
          .closest(".field").find(".error").first().text("");
  }

  // Validation rules for each field (returns "" if valid, else the message)
  var rules = {
    fullname: function (v) {
      return /^[A-Za-z][A-Za-z .]{2,49}$/.test(v) ? "" : "Enter a valid name (letters only, min 3).";
    },
    dob: function (v) {
      if (!v) return "Select your date of birth.";
      var age = (new Date() - new Date(v)) / (365.25 * 24 * 3600 * 1000);
      return age >= 16 && age <= 60 ? "" : "Age must be between 16 and 60.";
    },
    usn: function (v) {
      return /^[1-4][A-Z]{2}\d{2}[A-Z]{2}\d{3}$/i.test(v) ? "" : "Enter a valid USN (e.g. 1BI24CS038).";
    },
    email: function (v) {
      return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? "" : "Enter a valid email address.";
    },
    phone: function (v) {
      return /^[6-9]\d{9}$/.test(v) ? "" : "Enter a valid 10-digit mobile number.";
    },
    address: function (v) {
      return v.length >= 10 ? "" : "Address must be at least 10 characters.";
    },
    state: function (v) { return v ? "" : "Select a state."; },
    city: function (v) {
      return /^[A-Za-z ]{2,}$/.test(v) ? "" : "Enter a valid city.";
    },
    branch: function (v) { return v ? "" : "Select your branch."; },
    semester: function (v) { return v ? "" : "Select semester."; },
    password: function (v) {
      return /^(?=.*\d).{8,}$/.test(v) ? "" : "Min 8 characters with at least one number.";
    },
    cpassword: function (v) {
      return v && v === $("#password").val() ? "" : "Passwords do not match.";
    }
  };

  function validateField(id) {
    var $el = $("#" + id);
    var msg = rules[id]($.trim($el.val()));
    msg ? setError($el, msg) : setOk($el);
    return !msg;
  }

  // Live validation as the user types / leaves a field
  $.each(rules, function (id) {
    $("#" + id).on("blur change", function () { validateField(id); });
    $("#" + id).on("input", function () {
      if ($(this).hasClass("invalid")) validateField(id);
    });
  });

  // USN to uppercase automatically
  $("#usn").on("input", function () { $(this).val($(this).val().toUpperCase()); });

  // Allow only digits in phone
  $("#phone").on("input", function () { $(this).val($(this).val().replace(/\D/g, "")); });

  // Password strength meter
  $("#password").on("input", function () {
    var v = $(this).val(), score = 0;
    if (v.length >= 8) score++;
    if (/\d/.test(v)) score++;
    if (/[A-Z]/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    var colors = ["#e03131", "#e03131", "#f59f00", "#74b816", "#2f9e44"];
    $("#strengthBar").css({ width: (score * 25) + "%", background: colors[score] });
  });

  // Full check on submit
  $("#regForm").on("submit", function (e) {
    var ok = true;
    $.each(rules, function (id) { if (!validateField(id)) ok = false; });

    if (!$("input[name=gender]:checked").length) {
      $("#genderErr").text("Select your gender."); ok = false;
    } else $("#genderErr").text("");

    if (!$("input[name='skills[]']:checked").length) {
      $("#skillsErr").text("Select at least one skill."); ok = false;
    } else $("#skillsErr").text("");

    if (!$("#terms").is(":checked")) {
      $("#termsErr").text("You must accept the declaration."); ok = false;
    } else $("#termsErr").text("");

    if (!ok) {
      e.preventDefault();
      // Scroll to the first error
      var $first = $(".invalid").first();
      if (!$first.length) $first = $(".error").filter(function () { return $(this).text(); }).first();
      $("html, body").animate({ scrollTop: $first.offset().top - 80 }, 300);
    }
  });

  // Reset clears styles and messages
  $("#regForm").on("reset", function () {
    $(".invalid, .valid").removeClass("invalid valid");
    $(".error").text("");
    $("#strengthBar").css("width", 0);
  });
});
