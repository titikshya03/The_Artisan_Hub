function validate(e){
    e.preventDefault();
    let error = false;

    let form = document.getElementById("registerPForm");
    let dob = form.elements['dob'].value;
    let dobError = document.getElementById("dobError");

    let minDate = new Date("1980-01-01");
    let maxDate = new Date("2007-12-31");
    let givenDate = new Date(dob);
    if(dob === ""){
        dobError.innerHTML = "DOB is required";
        error = true;
    } else if(givenDate > maxDate  || givenDate < minDate){
        dobError.innerHTML = "Please enter a valid DOB from 1980 to 2007";
        error = true;
    }else {
        dobError.innerHTML = "";
    }

    if(!error){
        form.submit();
    }
}