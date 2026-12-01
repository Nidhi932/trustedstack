document.addEventListener("DOMContentLoaded", function () {
  const optOutBtnEl = document.getElementById("opt-out-btn");
  const optInBtnEl = document.getElementById("opt-in-btn");
  const optOutSection = document.getElementById("opt-out-section");
  const optInSection = document.getElementById("opt-in-section");

  function getCookieValue(cookieName) {
    var name = cookieName + "=";
    var decodedCookie = decodeURIComponent(document.cookie);
    var cookieArray = decodedCookie.split(";");
    for (var i = 0; i < cookieArray.length; i++) {
      var c = cookieArray[i];
      while (c.charAt(0) == " ") {
        c = c.substring(1);
      }
      if (c.indexOf(name) == 0) {
        return c.substring(name.length, c.length);
      }
    }
    return "";
  }

  /* toggler */
  let cookieValue = getCookieValue("ts_optout");
  if (cookieValue === "1") {
    // If the cookie exists and its value is 1, show opt-in section and hide opt-out section
    document.getElementById("opt-in-section").style.display = "block";
    document.getElementById("opt-out-section").style.display = "none";
  } else {
    // If the cookie does not exist or its value is not 1, show opt-out section and hide opt-in section
    document.getElementById("opt-in-section").style.display = "none";
    document.getElementById("opt-out-section").style.display = "block";
  }

  /* cookie specific variables */
  let ua = navigator.userAgent;
  let browser =
    ua.match(/(opera|chrome|safari|firefox|msie|trident(?=\/))\/?\s*(\d+)/i) ||
    [];
  let addSameSite =
    browser && browser.length
      ? browser[1].toLowerCase() === "chrome" &&
        Number.parseInt(browser[2]) >= 70
      : false;

  let getCookieDomain = () => {
    let currentURL = window.location.href;
    let parser = document.createElement("a");
    parser.href = currentURL;
    let currentDomain = parser.hostname;
    let domainParts = currentDomain.split(".");
    let lastParts = domainParts.slice(-2);
    return {
      parentDomain: lastParts.join("."),
      currentDomain: currentDomain,
    };
  };

  let { currentDomain: currentDomain, parentDomain: parentDomain } =
    getCookieDomain();

  let setCookie = function (cookieName, value, exdays) {
    let exdate = new Date();
    exdate.setDate(exdate.getDate() + exdays);
    let cookieContent =
      encodeURIComponent(value) +
      (exdays == null ? "" : "; expires=" + exdate.toUTCString());
    if (addSameSite || cookieName === "ts_optout") {
      document.cookie =
        cookieName +
        "=" +
        cookieContent +
        ";domain=." +
        parentDomain +
        ";path=/;SameSite=None;Secure=true;";
    } else {
      document.cookie =
        cookieName +
        "=" +
        cookieContent +
        ";domain=." +
        parentDomain +
        ";path=/;";
    }
  };

  let deleteCookie = function (cookieName) {
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=." +
      parentDomain +
      ";SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      parentDomain +
      ";SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      currentDomain +
      ";SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;domain=.www." +
      parentDomain +
      ";SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=." +
      parentDomain +
      ";path=/;SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      parentDomain +
      ";path=/;SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      currentDomain +
      ";path=/;SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;domain=.www." +
      parentDomain +
      ";path=/;SameSite=None;Secure=true;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=." +
      parentDomain +
      ";";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      parentDomain +
      ";";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      currentDomain +
      ";";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;domain=.www." +
      parentDomain +
      ";";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=." +
      parentDomain +
      ";path=/;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      parentDomain +
      ";path=/;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:01 GMT;domain=" +
      currentDomain +
      ";path=/;";
    document.cookie =
      cookieName +
      "=;expires=Thu, 01 Jan 1970 00:00:00 GMT;domain=.www." +
      parentDomain +
      ";path=/;";
      document.cookie = cookieName + '=; Max-Age=0; path=/';
  };

  let deleteOtherCookies = function() {
    var cookiesToBeSkipped = '__cmp';
    var i, x, y, ARRcookies = document.cookie.split(';')
    for (i = 0; i < ARRcookies.length; i++) {
      x = ARRcookies[i].substr(0, ARRcookies[i].indexOf('='))
      y = ARRcookies[i].substr(ARRcookies[i].indexOf('=') + 1)
      x = x.replace(/^\s+|\s+$/g, '')
      if (x.indexOf(cookiesToBeSkipped) == -1 || x == cookieValue) {
        deleteCookie(x)
      }
    }
  }

  if (optOutBtnEl !== null) {
    optOutBtnEl.addEventListener("click", function (evt) {
      evt.preventDefault();
      deleteOtherCookies();
      setCookie("ts_optout", 1, 730);
      optInSection.style.display = "block";
      optOutSection.style.display = "none";
    });
  }

  if (optInBtnEl !== null) {
    optInBtnEl.addEventListener("click", function (evt) {
      evt.preventDefault();
      deleteCookie("ts_optout");
      optOutSection.style.display = "block";
      optInSection.style.display = "none";
    });
  }
});
