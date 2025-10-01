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
    const postrequest = document.querySelector("#postrequest");
    const textarea = document.querySelector("#addMaintainance textarea");
    const alert = document.querySelector(".alert");
    const alertcontainer = document.querySelector("#alert-containerthis");

    postrequest.addEventListener("click",(event)=>{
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
                    maintainancestate:true,
                    text:textarea.value
                },
                success:(data)=>{
                    console.log(data);
                    if(data=="success"){
                        var message ="posted";
                        alertmessagereload(alert,alertcontainer,message);
                    }else{
                        var message = data;
                        alertmessage (alert,alertcontainer,message);
                        postrequest.removeAttribute("disabled");
                    }
                },error:(xhr,error)=>{
                    var message =error;
                    alertmessage (alert,alertcontainer,message);
                    postrequest.removeAttribute("disabled");
                }
            });
           

        }
    }
        
);

});