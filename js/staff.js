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
//get users from table 

document.addEventListener("DOMContentLoaded",()=>{
    const tbody = document.querySelector("tbody");
    const Lname = document.querySelector("#Lname"); 
    const Fname = document.querySelector("#Fname");
    const tel = document.querySelector("#tel");
    const Email = document.querySelector("#Email");
    const password = document.querySelector("#password");
    const alert = document.querySelector(".alert");
    const alertcontainer = document.querySelector("#alert-containerthis");
    const phoneAlert = document.querySelector(".phoneAlert");
    const emailAlert = document.querySelector(".emailAlert");
    const passwordAlert = document.querySelector(".passwordAlert");
    const fAlert = document.querySelector(".fAlert");
    const lAlert = document.querySelector(".lAlert");
   const addstaff = document.querySelector("#addstafftologin");
 
  var passwordstate= false;
  var emailState = false;
  var telState = false;
  var fState = false;
  var lState = false;
  let checkedValue;
   //radio 
 const adminRadio = document.querySelector("#adminRadio");
 const staffRadio = document.querySelector("#staffRadio");
 adminRadio.addEventListener("change",()=>{
  staffRadio.checked=false;
  checkedValue=adminRadio.value;
 });
 staffRadio.addEventListener("change",()=>{
  adminRadio.checked=false;
  checkedValue=staffRadio.value;
 });

    tel.addEventListener("blur",()=>{
        const registerPhone = document.querySelector("#tel").value;
        if (registerPhone !== '') {
          if (registerPhone.length === 10) {
              if (registerPhone[0] === '0') {
                  phoneAlert.style.display = "block";
                  phoneAlert.classList.add("text-success");
                  phoneAlert.classList.remove("text-danger");
                  phoneAlert.textContent = "Valid phone number";
                  telState= true;
              } else {
                  phoneAlert.style.display = "block";
                  phoneAlert.classList.add("text-danger");
                  phoneAlert.classList.remove("text-success");
                  phoneAlert.textContent = "Invalid phone number";
                  telState = false;
              }
          }
          else if(registerPhone.length>10){
            //check if there is a separetor
            if(registerPhone[10]==='|' && registerPhone[11]==='|'){
                if(registerPhone.length===22){
                  phoneAlert.style.display = "block";
                  phoneAlert.classList.add("text-success");
                  phoneAlert.classList.remove("text-danger");
                  phoneAlert.textContent = "Valid phone number with separator||";
                  telState= true;
                }else{
                  phoneAlert.style.display = "block";
                  phoneAlert.classList.add("text-danger");
                  phoneAlert.classList.remove("text-success");
                  phoneAlert.textContent = "invalid phone number after separator";
                  telState= false;
                }
            }else{
              phoneAlert.style.display = "block";
              phoneAlert.classList.add("text-danger");
              phoneAlert.classList.remove("text-success");
              phoneAlert.textContent = "no separator '||'";
            }
    
          } else {
              phoneAlert.style.display = "block";
              phoneAlert.classList.add("text-danger");
              phoneAlert.classList.remove("text-success");
              phoneAlert.textContent = "Invalid phone number";
          }
      } else {
          phoneAlert.style.display = "block";
          phoneAlert.classList.add("text-danger");
          phoneAlert.classList.remove("text-success");
          phoneAlert.textContent = "Empty phone number";
      }
      });
    
      Email.addEventListener("blur",()=>{
        const Email = document.querySelector("#Email").value;
        console.log("email");
        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if(!emailPattern.test(Email)){
          emailAlert.style.display = "block";
          emailAlert.classList.add("text-danger");
          emailAlert.classList.remove("text-success");
          emailAlert.textContent = "Invalid email";
          emailState = false;
        }else{
          emailAlert.style.display = "block";
          emailAlert.classList.add("text-success");
          emailAlert.classList.remove("text-danger");
          emailAlert.textContent = "valid email";
          emailState = true;
        }
      });
    
      Fname.addEventListener("blur",()=>{
        const Fname = document.querySelector("#Fname").value;
        if(!Fname){
          fAlert.classList.remove("text-success");
            fAlert.classList.add("text-danger");
            fAlert.textContent = "first name is required ";
            fState = false;
        }else{
            fAlert.style.display = "none";
            fAlert.textContent = " ";
            fState = true;
        }
      });
      
    
      Lname.addEventListener("blur",()=>{
        const Lname = document.querySelector("#Lname").value;
        if(!Lname){
          lAlert.classList.remove("text-success");
            lAlert.classList.add("text-danger");
            lAlert.textContent = "last name is required ";
            lState = false;
        }else{
            lAlert.style.display = "none";
            lAlert.textContent = " ";
            lState = true;
        }
      });
      password.addEventListener("blur",()=>{
        const password = document.querySelector("#password").value;
        var message = validationmessage(password);
        if(message!="valid password"){
          passwordAlert.style.display="block";
          passwordAlert.classList.add("text-danger");
          passwordAlert.textContent = message;
          passwordstate=false;
        }else{
          passwordAlert.style.display="none";
          passwordAlert.classList.remove("text-danger");
          passwordstate=true;
        }
      });
   
 addstaff.addEventListener("click",(event)=>{
    var message = "data";
    alertmessage (alert,alertcontainer,message);
    console.log("log");
  if(passwordstate && emailState && telState && fState && lState &&(adminRadio.checked ||staffRadio.checked)){
    event.currentTarget.setAttribute("disabled",true);
    $.ajax({
      url:"../php/insert_database.php",
      method:"POST",
      data:{
        addstaffstatus:true,
        Lname:Lname.value,
        Fname:Fname.value,
        tel:tel.value,
        Email:Email.value,
        password:password.value,
        checkedValue
      },
      success:(data)=>{
        if(data == "success"){
          var message = "staff added succesfully";
          alertmessagereload (alert,alertcontainer,message);
        }else if(data =="email exists"){
          addstaff.removeAttribute("disabled");
          var message =data;
         alertmessage (alert,alertcontainer,message);
        }else{
          addstaff.removeAttribute("disabled");
          var message = "error adding staff";
         alertmessage (alert,alertcontainer,message);
         console.log(data);
        }
      }
    });
  }else{
    var message = "check your form details";
    alertmessage (alert,alertcontainer,message);
    
  }
 });     
 $.ajax({
  url:"insert_database.php",
  method:"POST",
  data:{
    userData:true
  },
  success:(data)=>{
    //console.log(data);
    const jsonData = JSON.parse(data);
    //console.log(jsonData);
    const maped = jsonData.map((items)=>{
      return `
       <tr>
                    
                <td>${items.date_aded}</td>
                    <td>${items.first_name}</td>
                    <td>${items.last_name}</td>
                    <td>${items.rank}</td>
                    <td>${items.email}</td>
                    <td>
                    <button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                               <div class="dropdown-menu" aria-labelledby="ddd">
                                <a class="dropdown-item" data-bs-toggle="modal"  data-bs-target="#editstaff" data-set="${items.id}" id="editStaff">Edit</a>
                                <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#staffRemove" data-set="${items.id}" id="removeStaff">Remove</a>
                               </div>
                            </td>
                    
                </tr>
      `;
    }).join("");
    tbody.innerHTML=maped;
    const removeStaff = document.querySelectorAll("#removeStaff");
    const editStaff = document.querySelectorAll("#editStaff");
    const editStaffBtn = document.querySelector("#editStaffBtn");//for form
    const fname = document.querySelector("#staffRemove #firstName");
    const removeStaffBtn = document.querySelector("#staffRemove #removeStaffBtn");
    const lname = document.querySelector("#staffRemove #lastName");

    const editFname = document.querySelector("#editFname");
    const editLname = document.querySelector("#editLname");
    const editTel = document.querySelector("#editTel");
    const editEmail = document.querySelector("#editEmail");

    let editFnameStatus=false;
    let editLnameStatus=false;
    let editTelStatus=false;
    let editEmailStatus=false;

    let unid;
    let newData;
    editStaff.forEach(item=>{
      item.addEventListener("click",(event)=>{
        unid = event.target.dataset.set;
         newData = jsonData.filter((item)=>{
          return item.id===unid;
        });
        editFname.value=newData[0].first_name;
        editLname.value=newData[0].last_name;
        editTel.value=newData[0].tel;
        editEmail.value=newData[0].email;
      });
    });
    //check for change
    editFname.addEventListener("change",()=>{
      if(editFname.value !=newData[0].first_name && editFname.value!=''){
        editFnameStatus=true;
      }
      editFnameStatus=false;

    });
    editLname.addEventListener("change",()=>{
      if(editLname.value !=newData[0].last_name && editLname.value!=''){
        editLnameStatus=true;
      }
      editLnameStatus=true;

    });
    editTel.addEventListener("change",()=>{
      const tel = editTel.value;
      if(tel!=newData[0].tel){
        if(tel.length==10){
          if(tel[0]=='0'){
            console.log("okay");
            editTelStatus=true;
          }else{
            console.log("not okay");
            editTelStatus=false;
          }
          
        }else{
          editTelStatus=false;
        }
       console.log("not sam")
      }else{
      
        
      }
    });
    editEmail.addEventListener("change",()=>{
      if(editEmail.value!=newData[0].email){
        var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
        if(!emailPattern.test(editEmail.value)){
          //invalid
          console.log("invvalid email");
          editEmailStatus=false;
        }else{
          //vali email
          console.log("valid email");
          editEmailStatus=true;
        }
      }
    });
    editStaffBtn.addEventListener("click",()=>{
      if(editFnameStatus || editLnameStatus || editTelStatus || editEmailStatus){
        const editFname = document.querySelector("#editFname");
        const editLname = document.querySelector("#editLname");
        const editTel = document.querySelector("#editTel");
        const editEmail = document.querySelector("#editEmail");
        $.ajax({
          url:"insert_database.php",
          method:"POST",
          data:{
            editUserInfo:true,
            fname:editFname.value,
            lname:editLname.value,
            tel:editTel.value,
            email:editEmail.value,
            unid
          },
          success:(data)=>{
            if(data=="success"){
              var message = "staff info  updated";
              alertmessagereload (alert,alertcontainer,message);
            }else{
              var message = data;
              alertmessage (alert,alertcontainer,message);
            }
          }
        });
      }else{
        var message = "Check user details";
        alertmessage (alert,alertcontainer,message);

      }
    });
    removeStaff.forEach(item => {
      item.addEventListener("click",(event)=>{
        if(event.target.id ==='removeStaff'){
          unid=event.target.dataset.set;
          console.log();
          const newData = jsonData.filter((item)=>{
            return item.id===unid;
          });
          console.log(newData);
          fname.innerHTML = newData[0].first_name;
          lname.innerHTML = newData[0].last_name;
         }
      });
    });
    removeStaffBtn.addEventListener("click",()=>{
      console.log(unid);
      $.ajax({
        url:"insert_database.php",
        method:"POST",
        data:{
          removeStaff:true,
          unid
        },
        success:(data)=>{
          console.log(data);
          if(data=="success"){
            var message = "staff removed succesfully";
           alertmessagereload (alert,alertcontainer,message);
          }else{
            var message = "error removing staff";
            alertmessage (alert,alertcontainer,message);
          }
        }
      });
    });
 
  },
  error:()=>{}
 });

});