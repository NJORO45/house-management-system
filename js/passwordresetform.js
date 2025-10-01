document.addEventListener("click",()=>{
    const resetpassword = document.querySelector("#resetpassword");
    const email = document.querySelector("#email");
    const emailError = document.querySelector("#emailError");
    var emailState = false;
    email.addEventListener("blur",()=>{
        const email = document.querySelector("#email").value;
        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if(!emailPattern.test(email)){
            emailError.style.display = "block";
            emailError.classList.add("text-danger");
            emailError.classList.remove("text-success");
            emailError.textContent = "Invalid email";
            emailState = false;
        }else{
            emailError.style.display = "none";
            emailState = true;
        }
      });
      resetpassword.addEventListener("click",(event)=>{
        event.currentTarget.setAttribute("disabled",true);
        if(emailState){
            const emailvalue = document.querySelector("#email").value;
            emailError.style.display = "block";
            emailError.classList.add("text-success");
            emailError.classList.remove("text-danger");
            emailError.textContent = "a link was sent to you email if it exists";
            $.ajax({
                url:"php/insert_database.php",
                method:"POST",
                data:{
                    resetpasswordform:true,
                    emailvalue
                },
                success:(data)=>{
                    console.log(data);
                }
            });
        }
      });
});