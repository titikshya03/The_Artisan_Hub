function validate(e){
    e.preventDefault();
    let error = false;

    let form = document.getElementById("Loginform");
    let email = form.elements["email"].value;
    let password = form.elements["password"].value;

    let emailError = document.getElementById("nameError");
    let passwordError = document.getElementById("passwordError");

    let emailPattern = /^[a-z0-9_\.]{3,}@[a-z0-9\.]{3,15}\.[a-z]{2,5}$/;
    if(email === ""){
        emailError.innerHTML = "Email ID is required";
        error = true;
    } else if(!emailPattern.test(email)){
        emailError.innerHTML = "Invalid Email ID format";
        error = true;
    } else{
        emailError.innerHTML = "";
    }

    if(password === ""){
        passwordError.innerHTML = "Password is required";
        error = true;
    } 
    // else if(){
    //     passwordError.innerHTML = "Password is incorrect";
    //     error = true;
    // }

    if(!error){
        form.submit();
    }
}