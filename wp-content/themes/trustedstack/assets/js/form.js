(function ($) {
    var bannedInputs = ['mailinator.com', 'burpcollaborator', 'ngrok', ':'];
    var bannedEmailDomains = ["mailinator.com"];


    const rsvpValidationExtended = (function () {
        const generalValidation = function (value, element) {
            flag = true;
            value = value.toLowerCase();
            if (value.indexOf('http://') > -1 || value.indexOf('https://') > -1) {
                value = value.replace(value, value.split('://')[1]);
            }
            jQuery.each(bannedInputs, function (key, inputvalue) {
                if (value.indexOf(bannedInputs[key]) > -1) {
                    flag = false;
                    return false;
                }
            })
            return flag;
        }

        const validateFullName = function (value, element) {
            var fullNameRegex = /^[a-zA-Z '’]+$/i;
            return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(fullNameRegex));
        }

        const validateCompanyName = function (value, element) {
            var companyNameRegex = /^[A-Za-z0-9 ]{2,80}$/i;
            return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(companyNameRegex));
        }

        const validateEmailName = function (value, element) {
            var emailRegex = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,14}|[0-9]{1,3})(\]?)$/;
            return this.optional(element) || (!!value.trim().toLocaleLowerCase().match(emailRegex));
        }

        const bannedDomainsCheck = function (value, element) {
            var domain = value.split('@')[1];
            return bannedEmailDomains.indexOf(domain) < 0;
        }


        return {
            generalValidation,
            validateEmailName,
            bannedDomainsCheck,
            validateFullName,
            validateCompanyName
        }

    })();

    jQuery.validator.addMethod("firstname", rsvpValidationExtended.validateFullName, "Please enter your first name!");
    jQuery.validator.addMethod("lastname", rsvpValidationExtended.validateFullName, "Please enter your last name!");
    jQuery.validator.addMethod("company", rsvpValidationExtended.validateCompanyName, "Please enter your company name!");
    jQuery.validator.addMethod("generalvalidation", rsvpValidationExtended.generalValidation, "Please enter a valid input!")
    jQuery.validator.addMethod("validateEmail", rsvpValidationExtended.validateEmailName, "Please enter a valid email address!");
    jQuery.validator.addMethod("bannedDomain", rsvpValidationExtended.bannedDomainsCheck, "Please enter a valid email address!");
    $.validator.addClassRules({
        "contact-email": {
            required: true,
            validateEmail: true,
            generalvalidation: true,
            bannedDomain: true,
            maxlength: 150,
        },
        'firstname': {
            generalvalidation: true,
            firstname: true,
            maxlength: 100,
        },
        'lastname': {
            generalvalidation: true,
            lastname: true,
            maxlength: 100,
        },
        'company': {
            generalvalidation: true,
            company: true,
            maxlength: 250,
        },
        'text-area': {
            generalvalidation: true,
            maxlength: 500,
        }
    });

    $('.contact-section input').each(function (index, item) {
        item.setAttribute('autocomplete', 'off')
    });


    $('.contact-email, .firstname, .lastname, .company, .text-area').on('keyup focus blur change click', function (e) {
        if ($('.contact-section form[id="rsvp-form"]').validate().checkForm()) {
            $('.submit-btn').removeAttr('disabled');
        } else {
            $('.submit-btn').attr('disabled', 'disabled');
        }
    });
})(jQuery);