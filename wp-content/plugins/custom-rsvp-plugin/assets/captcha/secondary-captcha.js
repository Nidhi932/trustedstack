(function($, undefined) {

    var possibleCharacters = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789";

    var defaults = {

        selector: "#captcha",
        text: null,
        randomText: true,
        randomColours: true,
        width: 300,
        height: 163,
        colour1: null,
        colour2: null,
        font: 'normal 42px "Comic Sans MS", cursive, sans-serif',
    };

    var CAPTCHA = function(config) {

        var that = this;

        this._settings = $.extend({}, defaults, config || {});

        this._container = $(this._settings.selector);

        var canvasWrapper = $('<div>').prependTo(this._container);

        this._canvas = $('<canvas>').appendTo(canvasWrapper).attr("width", this._settings.width).attr("height", this._settings.height);           

        this._context = this._canvas.get(0).getContext("2d");

        this._captchaField = this._container.find('.user-text')
                .on('keyup input change', function() {
                    that.validate($('.user-text').val());
                });

        window._isValidated = false

    };

    CAPTCHA.prototype = {

        generate: function() {

            var context = this._context;

            //if there's no text, set the flag to randomly generate some
            if (this._settings.text == null || this._settings.text == '') {
                this._settings.randomText = true;
            }

            if (this._settings.randomText) {
                this._generateRandomText();
            } else {
                this._settings.text = this.decode(this._settings.text);
            }

            context.font = this._settings.font;
            context.fillStyle = 'black';

            context.setTransform((Math.random() / 10) + 0.9, //scalex
                0.1 - (Math.random() / 5), //skewx
                0.1 - (Math.random() / 5), //skewy
                (Math.random() / 10) + 0.9, //scaley
                (Math.random() * 20) + 10, //transx
                100); //transy
            context.fillText(this._settings.text, 0, 0);

            context.setTransform(1, 0, 0, 1, 0, 0);
            var numRandomCurves = Math.floor((Math.random() * 1) + 2);
            for (var i = 0; i < numRandomCurves; i++) {
                this._drawRandomCurve();
            }

        },

        validate: function(userText) {
            let errorField = document.querySelector('.secondary-captcha-error');
            if(userText === this._settings.text){
                errorField.style.display = 'none';
                this._isValidated = true;
                window._isValidated = true;
                $('.submit-btn').removeAttr('disabled');
            } else {
                errorField.style.display = 'flex';
                errorField.innerText = 'Invalid Captcha';
                window._isValidated = false;
                $('.submit-btn').attr('disabled', 'disabled');
            }
        },

        decode: function(cipherText) {
            var decodedText = '';
            cipherText.split(".").forEach(function(element) {
                decodedText += String.fromCharCode(element);
            });
            return atob(decodedText);
        },

        _generateRandomText: function() {
            this._settings.text = '';
            var length = Math.floor((Math.random() * 3) + 6);
            for (var i = 0; i < length; i++) {
                this._settings.text += possibleCharacters.charAt(Math.floor(Math.random() * possibleCharacters.length));
            }
        },

        _drawRandomCurve: function() {

            var ctx = this._context;
            ctx.lineWidth = 3;
            ctx.strokeStyle = "rgb(0,0,0)";
            ctx.beginPath();
            ctx.moveTo(Math.floor((Math.random() * this._settings.width)), Math.floor((Math.random() * this._settings.height)));
            ctx.bezierCurveTo(Math.floor((Math.random() * this._settings.width)), Math.floor((Math.random() * this._settings.height)),
                Math.floor((Math.random() * this._settings.width)), Math.floor((Math.random() * this._settings.height)),
                Math.floor((Math.random() * this._settings.width)), Math.floor((Math.random() * this._settings.height)));
            ctx.stroke();
        },

    };

    $.Captcha = CAPTCHA || {};
    $('.submit-btn').attr('disabled', 'disabled');
    window.SecondaryCaptcha = CAPTCHA || {};
})(jQuery);