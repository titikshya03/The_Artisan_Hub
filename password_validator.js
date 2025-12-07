function validate(e){
    let error = false;
    e.preventDefault();

    let form = document.getElementById('passwordForm');
    let password = form.elements['password'].value;
    let c_pass = form.elements['c_pass'].value;

    let passwordError = document.getElementById('passwordError');
    let c_passError = document.getElementById('c_passError');
    
    let passErrMsg = ""
    if(password === ""){
        passErrMsg +="Password is required<br>"
        error = true
    }
    if(!/[a-z]/.test(password)){
        passErrMsg +="Password should have 1 lower case character<br>"
        error = true
    }
    if(!/[A-Z]/.test(password)){
        passErrMsg +="Password should have 1 upper case characte<br>"
        error = true
    }
    if(!/[0-9]/.test(password)){
        passErrMsg +="Password should have 1 number<br>"
        error = true
    }
    if(!/[!@#$%^&*(),.?":{}|<>]/.test(password)){
        passErrMsg +="Password should have 1 special character<br>"
        error = true
    }
    if(password.length < 8 || password.length >15){
        passErrMsg +="Password length should be between 8 -15<br>"
        error = true
    }

    if(c_pass === ""){
        c_passError.innerHTML = "Confirm Password is required"
        error = true
    } else if(c_pass !== password){
        c_passError.innerHTML = "Passwords do not match"
        form.elements['pass'].value = ""
        form.elements['c_pass'].value = ""
        error = true
    } else {
        c_passError.innerHTML = ""
    }
    if(passErrMsg === ""){
        passwordError.innerHTML = ""
    } else {
        passwordError.innerHTML = passErrMsg
    }

    if(!error){
        form.submit();
    }
}