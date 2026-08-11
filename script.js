alert("script.js is loaded!");

function validateForm() {

    let fullname = document.forms["bookingForm"]["fullname"].value;
    let phone = document.forms["bookingForm"]["phone"].value;

    // Check full name
    if (fullname.length < 3) {
        alert("Full name must be at least 3 characters long.");
        return false;
    }

    // Remove spaces
    phone = phone.replace(/\s/g, "");

    // Check phone number length
    if (phone.length < 10) {
        alert("Please enter a valid phone number with at least 10 digits.");
        return false;
    }

    return true;
}