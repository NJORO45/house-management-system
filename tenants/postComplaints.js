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
                             window.location.reload();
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
addEventListener("DOMContentLoaded",()=>{
    const postComplaint = document.querySelector("#postComplaint");
    const textarea = document.querySelector("#addComplaint textarea");
    const alert = document.querySelector(".alert");
    const alertcontainer = document.querySelector("#alert-containerthis");

    postComplaint.addEventListener("click",(event)=>{
        console.log("clicked",textarea.value);
        if(textarea.value==" "){

            console.log("field empty");
            var message = "field is empty";
            alertmessage (alert,alertcontainer,message);
        }else{
            console.log("field not empty");
            event.target.setAttribute("disabled",true);
            $.ajax({
                url:"tenantsData.php",
                method:"POST",
                data:{
                    Complainstate:true,
                    text:textarea.value
                },
                success:(data)=>{
                    if(data=="success"){
                        var message ="posted";
                        alertmessagereload(alert,alertcontainer,message);
                    }else{
                        var message = data;
                        alertmessage (alert,alertcontainer,message);
                        postComplaint.removeAttribute("disabled");
                    }
                },error:(xhr,error)=>{
                    console.log(error);
                    postComplaint.removeAttribute("disabled");
                }
            });
            //postComplaint.removeAttribute("disabled");
            

        }
    }
        
);

});