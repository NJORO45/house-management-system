function validationmessage(password) {
    const minlength = 5;
    const maxlength = 20;
    const hasspecialchar = /[!@#$%^&*(),.?":{}|<>]/.test(password);

    if (password.length < minlength || password.length > maxlength) {
        return "Password must be between 5 and 20 characters.";
    }
    if (!hasspecialchar) {
        return "Password must include at least one special character.";
    }
    return "valid password";
}
function alertmessagereload (alert,alertcontainer,message){
    alertcontainer.style.display='block';
                         alert.innerHTML=message;
                         alert.classList.add("show");
                         //alertcontainer.style.display = 'block';
                         setTimeout(function(){
                           alertcontainer.style.display='block';
                             alert.classList.remove("show");
                         },1000);
                         setTimeout(function(){
                           alertcontainer.style.display='none';
                             window.location="/";
                         },1200);
 }
 function alertmessage(alert,alertcontainer,message){
    alertcontainer.style.display='block';
                         alert.innerHTML=message;
                         alert.classList.add("show");
                         //alertcontainer.style.display = 'block';
                         setTimeout(function(){
                           alertcontainer.style.display='block';
                             alert.classList.remove("show");
                         },1000);
                         setTimeout(function(){
                           alertcontainer.style.display='none';
                            
                         },1200);
 }

document.addEventListener("DOMContentLoaded",()=>{
    const resetpasswordlink = document.querySelector("#resetpasswordlink");
    const newpassword = document.querySelector("#newpassword");
    const confirmpassword = document.querySelector("#confirmpassword");
    const token = document.querySelector("#token").value;
    const alert = document.querySelector(".alert");
    const alertcontainer = document.querySelector("#alert-containerthis");
    const newpasswordError = document.querySelector("#newpasswordError");
    const confirmpasswordError = document.querySelector("#confirmpasswordError");
    var newpasswordstate=false;
    var confirmpasswordstate=false;
    var confirmpasswordvalue='';
        //new password validation
        newpassword.addEventListener("blur",()=>{
            const newpasswordvalue = newpassword.value.trim();
            //validate 
            //console.log(newpasswordvalue);
            console.log(newpasswordstate);
            const validresults = validationmessage(newpasswordvalue);
            if(validresults=="valid password"){
                newpasswordstate=true;
                newpasswordError.innerHTML=validresults;
                newpasswordError.classList.remove("text-danger");
                newpasswordError.classList.add("text-success");
                console.log(newpasswordstate);
            }else{
                newpasswordError.innerHTML=validresults;
                newpasswordError.classList.add("text-danger");
                newpasswordError.classList.remove("text-success");
            }
            
            
            
        });
        confirmpassword.addEventListener("blur",()=>{
            const newpasswordvalue = newpassword.value.trim();
             confirmpasswordvalue = confirmpassword.value.trim();
             console.log(confirmpasswordvalue);
             console.log(newpasswordvalue);
            if(confirmpasswordvalue==newpasswordvalue){
                confirmpasswordstate=true;
                confirmpasswordvalue=confirmpasswordvalue;
                confirmpasswordError.innerHTML = "password matched";
                confirmpasswordError.classList.remove("text-danger");
                confirmpasswordError.classList.add("text-success");
            }else{
                confirmpasswordError.innerHTML = "password didn't matched";
            confirmpasswordError.classList.add("text-danger");
            confirmpasswordError.classList.remove("text-success");
            }
        });
        resetpasswordlink.addEventListener("click",(event)=>{
            if(confirmpasswordstate && newpasswordstate){
                event.currentTarget.setAttribute("disabled",true);
                $.ajax({
                    url:"php/insert_database.php",
                    method:"POST",
                    data:{
                        token,
                        confirmpasswordvalue
                    },
                    success:(data)=>{
                        var message = "staff added succesfully";
                        //alertmessagereload (alert,alertcontainer,message);
                        if(data=="success"){
                            var message = "password reset succesfully";
                            alertmessagereload (alert,alertcontainer,message);
                        }else{
                            var message = data;
                            alertmessage (alert,alertcontainer,message);
                        }
                        
                    }
                });
            }else{

            }

        });
});