function profileFormValidation(){
    
    var name = document.profileForm.profileName.value.trim();
    var email = document.profileForm.profileEmail.value.trim();
    var phoneNo = document.profileForm.profilePhone.value.trim();
    var gender = document.profileForm.profileGender.value.trim();
    var birth = document.profileForm.profileBirth.value.trim();

    

    let nameLen = name.length;
    let emailLen = email.length;
    let phoneLen = phoneNo.length;
    let genderLen = gender.length;
    let birthLen = birth.length;
   

    if(nameLen==0 || emailLen ==0 || phoneLen ==0 || genderLen ==0 || birthLen ==0){
        alert("All the fields must be entered");
        return false;
    }
    
    else if(!name.match(/^[A-Za-z0-9]+$/) || nameLen < 8){
        alert("User name must be at least 8 characters with alphabets and numbers");
        return false; 
    }
    
    else if(!email.match(/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/)){
        alert("Email must be written in standard format");
        return false;
    }
    else if (!(gender === "Male" || gender === "Female")) {
        alert("Gender must be either Male or Female");
        return false;
    
    }else if(!birth.match(/^(19|20)\d{2}-(0[1-9]|1[0-2])-(0[1-9]|[12]\d|3[01])$/)){
        alert("Date must be in YYYY-MM-DD format");
        return false;

    }
    else if(!phoneNo.match(/^(0?\d{9}|\d{10})$/)){
        alert("Phone number should have 9 or 10 digits, with or without starting 0");
        return false;             
    }
    
    return true;
}
function updateConfirmation(){
    return confirm("Are you sure you want to update these details");
    
}