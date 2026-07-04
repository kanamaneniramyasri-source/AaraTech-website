// Welcome Message
console.log("Welcome to Aara Tech Website");

// CTA Button Click
const buttons = document.querySelectorAll(".btn");

buttons.forEach(button => {
    button.addEventListener("click", () => {
        alert("Thank you for choosing Aara Tech!");
    });
});

// Contact Form Validation
const form = document.querySelector("form");

if(form){
    form.addEventListener("submit", function(event){

        const name = document.querySelector('input[name="name"]').value;
        const email = document.querySelector('input[name="email"]').value;

        if(name.trim() === ""){
            alert("Please enter your name");
            event.preventDefault();
            return;
        }

        if(email.trim() === ""){
            alert("Please enter your email");
            event.preventDefault();
            return;
        }

        alert("Form submitted successfully!");
    });
}


