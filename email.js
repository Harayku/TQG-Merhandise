
function sendMail(event) {
    event.preventDefault(); // Stop the form from submitting and refreshing the page

    const submitButton = document.getElementById("submitBtn");
    submitButton.disabled = true;
    submitButton.textContent = "Sending...";

    const parms = {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        subject: document.getElementById("subject").value,
        message: document.getElementById("message").value,
    };

    emailjs.send("service_86sj5qr", "template_xbrvzxm", parms)
        .then(function(response) {
            alert("Email sent successfully!");
            console.log("SUCCESS!", response.status, response.text);
            submitButton.disabled = false;
            submitButton.textContent = "Submit";
        }, function(error) {
            alert("Failed to send email. Please try again.");
            console.error("FAILED...", error);
            submitButton.disabled = false;
            submitButton.textContent = "Submit";
        });
}