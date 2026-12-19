/** Έλεγχος των φορμών στον browser, με τα ίδια μοτίβα με την PHP. */
var usernamePattern = /^[a-zA-Z0-9_]{3,30}$/;
var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
var passwordPattern = /^.{8,64}$/;

/** Επιστρέφει το πρώτο μήνυμα σφάλματος της φόρμας ή κενό κείμενο. */
function formError(form) {
  if (form.id === "register-form" && !usernamePattern.test(form.username.value)) {
    return "Το όνομα χρήστη χρειάζεται 3 έως 30 λατινικά γράμματα, αριθμούς ή κάτω παύλες.";
  }
  if (!emailPattern.test(form.email.value)) {
    return "Συμπλήρωσε ένα έγκυρο email.";
  }
  if (!passwordPattern.test(form.password.value)) {
    return "Ο κωδικός πρόσβασης χρειάζεται 8 έως 64 χαρακτήρες.";
  }
  if (form.id === "register-form" && form.role_id.value === "") {
    return "Επίλεξε ρόλο.";
  }
  if (form.id === "register-form" && form.code.value === "") {
    return "Συμπλήρωσε τον ειδικό κωδικό εγγραφής.";
  }
  return "";
}

var form = document.querySelector("main form");

form.addEventListener("submit", function (event) {
  var message = formError(form);
  var box = document.getElementById("form-error");

  box.textContent = message;
  box.hidden = message === "";

  if (message !== "") {
    event.preventDefault();
  }
});
