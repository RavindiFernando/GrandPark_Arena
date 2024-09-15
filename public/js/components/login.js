document.addEventListener("DOMContentLoaded", () => {
    const signupButton = document.getElementById("sgbt1");
    const loginButton = document.getElementById("lgbt1");
    const signinSection = document.getElementById("sign-in");
    const signupSection = document.getElementById("sign-up");
    const sgi =document.getElementById("sgi");
    const lgi=document.getElementById("lgi");
    const signup=document.getElementById("sign_up")
    const login=document.getElementById("login")
    const lga=document.getElementById("lga")
    const sga=document.getElementById("sga")

    signupButton.addEventListener("click", () => {
        signinSection.classList.add("active");
        signupSection.classList.remove("active");
        sgi.classList.remove("active");
        lgi.classList.add("active");
        signup.style.transform = "translatex(-110%)";
        signup.style.opacity = "0";
        login.style.opacity = "1";
        login.style.transform = "translatex(0%)";

    });

    lga.addEventListener("click", (event) => {
        event.preventDefault();
        signinSection.classList.add("active");
        signupSection.classList.remove("active");
        sgi.classList.remove("active");
        lgi.classList.add("active");
        signup.style.transform = "translatex(-110%)";
        signup.style.opacity = "0";
        login.style.opacity = "1";
        login.style.transform = "translatex(0%)";

    });

    loginButton.addEventListener("click", () => {
        signinSection.classList.remove("active")
        signupSection.classList.add("active")
        sgi.classList.add("active");
        lgi.classList.remove("active");
        login.style.transform = "translatex(-110%)";
        login.style.opacity = "0";
        signup.style.opacity = "1";
        signup.style.transform = "translatex(0%)";
    })

    sga.addEventListener("click", (event) => {
        event.preventDefault();
        signinSection.classList.remove("active")
        signupSection.classList.add("active")
        sgi.classList.add("active");
        lgi.classList.remove("active");
        login.style.transform = "translatex(-110%)";
        login.style.opacity = "0";
        signup.style.opacity = "1";
        signup.style.transform = "translatex(0%)";
    })
    
    sgi.addEventListener("click", () => {
        signinSection.classList.remove("active")
        signupSection.classList.add("active")
        sgi.classList.add("active");
        lgi.classList.remove("active");
        login.style.transform = "translatex(-110%)";
        login.style.opacity = "0";
        signup.style.opacity = "1";
        signup.style.transform = "translatex(0%)";
    })


    lgi.addEventListener("click", () => {
        signinSection.classList.add("active");
        signupSection.classList.remove("active");
        sgi.classList.remove("active");
        lgi.classList.add("active");
        signup.style.transform = "translatex(-110%)";
        signup.style.opacity = "0";
        login.style.opacity = "1";
        login.style.transform = "translatex(0%)";

    });
})


