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
document.addEventListener("DOMContentLoaded",()=>{
const ovelap = document.querySelector(".ovelap"); 
  const leftsidebar = document.querySelector(".leftsidebar");
  const hamburger = document.querySelector(".hamburger");
  const close = document.querySelector(".leftsidebar-header i");
  const logout = document.querySelector("#logout");
  const alert = document.querySelector(".alert");
const alertcontainer = document.querySelector("#alert-containerthis");

  // Toggle sidebar and overlay on hamburger click
  hamburger.addEventListener("click", () => {
      leftsidebar.classList.toggle("active");
      ovelap.classList.toggle("active");
  });
  
  // Hide sidebar and overlay when overlap is clicked
  ovelap.addEventListener("click", () => {
      leftsidebar.classList.remove("active");
      ovelap.classList.remove("active");
  });
  // Hide sidebar and overlay when closw is clicked
  close.addEventListener("click",()=>{
      leftsidebar.classList.remove("active");
      ovelap.classList.remove("active");
  });
  logout.addEventListener("click",()=>{
      $.ajax({
          url:"tenantsData.php",
          method:"POST",
          data:{logoutstate:true},
          success:(data)=>{
            console.log(data);
            const jsondata= JSON.parse(data);
            console.log(jsondata);
              if(jsondata.message=="success"){
                  var message ="loging out ";
                  alertmessagereload (alert,alertcontainer,message);
              }else{
                  var message ="anable to logout ";
                  alertmessage (alert,alertcontainer,message);
              }
          },
          error:(xhr,status,error)=>{
            console.log(error);
          }
      });
  });
});