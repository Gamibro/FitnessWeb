function validations(){
    

    var name = document.registrationForm.userName.value.trim();
    var email = document.registrationForm.emailAddress.value.trim();
    var password = document.registrationForm.userPassword.value.trim();
    var phoneNo = document.registrationForm.userPhone.value.trim();
    var birth = document.registrationForm.userBirth.value.trim();

    var genderMale = document.registrationForm.gender[0].checked;
    var genderFemale = document.registrationForm.gender[1].checked;

    let nameLen = name.length;
    let emailLen = email.length;
    let passLen = password.length;
    let phoneLen = phoneNo.length;
   

    if(nameLen==0 || emailLen ==0 || passLen ==0 || phoneLen ==0){
        alert("All the fields must be entered");
        return false;
    }
    else if(!genderMale && !genderFemale){
        alert("Please select your gender");
        return false;
    }
    else if(!name.match(/^[A-Za-z0-9]+$/) || nameLen !==8){
        alert("User name must have 8 values with alphabets and numbers");
        return false; 
    }
    else if(!email.match(/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)){
        alert("Email must be written in standard format");
        return false;
    }
    else if(!password.match(/^[A-Za-z0-9@]+$/) || passLen !==8){
        alert("Password must have eight characters with characters digits and @ sign");
        return false;      
    }
    else if(!phoneNo.match(/^\d{10}$/)){
        alert("Phone number should have 10 digits");
        return false;             
    }
    return true;
}