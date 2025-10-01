document.addEventListener("DOMContentLoaded",()=>{

    const Close = document.querySelector("#Close");
    const alert = document.querySelector(".alert");
    const btn= document.querySelector("#btn");
    const emailError = document.querySelector("#emailError");
    const passError = document.querySelector("#passError");
    var passstate=false;
    var emailstate=false;
    btn.addEventListener("click",()=>{
        const email = document.querySelector("#email").value;
    const password = document.querySelector("#password").value;
        //check if form if filed
        console.log(email);
        if (!email) {
            emailError.textContent = "Please enter your email.";
            emailstate=false;
        } else {
            emailError.textContent = "";
            emailstate=true;
        }
    
        if (!password) {
            passError.textContent = "Please enter your password.";
            passstate=false;
        } else {
            passError.textContent = "";
            passstate=true;
        }

        if(passstate==true && emailstate==true){
            $.ajax({
                url:"tenantsData.php",
                method:"POST",
                data:{
                    loginOutho:true,
                    email,
                    password
                },
                success:function(data){
                    console.log(data);
                    let jsonData = JSON.parse(data);
                    //console.log(jsonData);
                    //for email
                    if(jsonData.message=='email not found'){
                        emailError.textContent = "email not found";
                    }
                    //for password
                    if(jsonData.message=='password correct'){
                        //show success message 
                         alert.classList.add("show");
                        //the check rank and redirect to appropriate pages
                        setTimeout(function(){
                            alert.classList.remove("show");
                        },1000);
                         setTimeout(function(){
                            window.location="tenantshomepage.php";
                         },1100);
                    }else if(jsonData.message=='wrong password'){
                        passError.textContent = "Incorrect password";
                    }
                },
                error:(xhr,status,error)=>{
                    console.log(error);
                }
                
            });
        }
    });

});