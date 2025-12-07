function validate(e){
    e.preventDefault();
    let error = false;

    let form = document.getElementById("registerCForm");
    let email = form.elements["email"].value;
    let phone = form.elements["phone"].value;

    let emailError = document.getElementById("emailError");
    let phoneError = document.getElementById("phoneError");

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

    let phonePattern = /^[6-9][0-9]{9}$/;
    if(phone === ""){
        phoneError.innerHTML = "Phone Number is required";
        error = true;
    } else if(!phonePattern.test(phone)){
        phoneError.innerHTML = "Invalid Phone Number format";
        error = true;
    } else{
        phoneError.innerHTML = "";
    }

    if(!error){
        form.submit();
    }

}