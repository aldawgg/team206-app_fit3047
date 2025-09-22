document.addEventListener("DOMContentLoaded", function() {
    var input = document.getElementById('inputPassword');
    var strengthBar = document.getElementById('meter');

    input.addEventListener("keyup", function(){
        checkPasswordStrength(input.value);
        console.log("this method is called");
    });

    function checkPasswordStrength(password) {
        var strength = 0;
        if (password.match(/[a-z]+/)) {
          strength += 1;
        }
        if (password.match(/[A-Z]+/)) {
          strength += 1;
        }
        if (password.match(/[0-9]+/)) {
          strength += 1;
        }
        if (password.match(/[$@#&!]+/)) {
          strength += 1;
        }

        if (password.length >= 8) {
          strength += 1;
        }

        switch(strength) {
          case 0:
            strengthBar.value = 0;
            break;
          case 1:
            strengthBar.value = 20;
            break;
          case 2:
            strengthBar.value = 40;
            break;
          case 3:
            strengthBar.value = 60;
            break;
          case 4:
            strengthBar.value = 80;
            break;
          case 5:
            strengthBar.value = 100;
            break;
        }
    }
});