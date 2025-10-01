function create_UUID(){
  var dt = new Date().getTime();
  var uuid = 'xyxy'.replace(/[xy]/g, function(c) {
      var r = (dt + Math.random()*16)%16 | 0;
      dt = Math.floor(dt/16);
      return (c=='x' ? r :(r&0x3|0x8)).toString(16);
  });
  return uuid;
}

function readContent(content){
	//let reader= new FileReader();
	/*reader.addEventListener("load",(e)=>{
		e.preventDefault();
		//console.log(reader.result);
	
	});*/
  var fileExtensions = ["image/jpeg", "image/png", "image/gif", "application/pdf"];
  for (var index in fileExtensions) {
    if (content[0].type === fileExtensions[index]) {
      return true; // return true only if a match is found
    }
  }
  return false; // only return false after the loop has checked all values
	/*
		if(content[0].type!="image/png"||content[0].type!="image/jpeg"||content[0].type!="image/gif")
		{
		return "file not an image";
			return content[0].type;
		}
		else
		{
			return "file ins an image";
			return content[0].type;
		}*/
	//return reader.readAsDataURL(content[0]);
	//return content[0].type;
}
document.addEventListener("DOMContentLoaded", function() {
  const dropdowncontainer = document.querySelectorAll(".dropdown-container");
  const selectLocationss = document.querySelector("#selectLocationss"); 
  const selectHousess = document.querySelector("#selectHousess");
  const selectDropdown = document.querySelector("#selectDropdown"); 
  const houseDropdown = document.querySelector("#houseDropdown");
  const addTenants = document.querySelector("#addTenants");
  const tbody = document.querySelector("tbody");
  const Lname = document.querySelector("#Lname"); 
  const Fname = document.querySelector("#Fname");
  const tel = document.querySelector("#tel");
  const email = document.querySelector("#email");
  const alert = document.querySelector(".alert");
  const alertcontainer = document.querySelector("#alert-containerthis");
  const phoneAlert = document.querySelector(".phoneAlert");
  const emailAlert = document.querySelector(".emailAlert");
  const fAlert = document.querySelector(".fAlert");
  const lAlert = document.querySelector(".lAlert");
 const saveChanges = document.querySelector("#saveChanges");
 
 const selectdiv = document.querySelectorAll(".selectdiv");
 const selectlocation = document.querySelector("#selectlocation");
 const selecthouses = document.querySelector("#selecthouses");
 const searchbtn = document.querySelector("#searchbtn");

  //files
  const nationalId = document.querySelector("#nationalId");
  const contract = document.querySelector("#contract");
  var idState=false;
  var contractState=false;
  var datavaluestate= false;
  var idvaluestate = false;
  var housedatavaluestate= false;
  var emailState = false;
  var telState = false;
  var fState = false;
  var lState = false;
  var idnewName='';
  var contractnewName ='';
  var datavalue='';
  var idvalue='';
  var housedatavalue='';
  var houseidvalue='';
  var tenantuinid='';
  var tenantsjson='';
//get tenants from  database
$.ajax({
  url:"../php/insert_database.php",
  method:"POST",
  data:{tenantsdata:true},
  success:function(data){
    console.log(JSON.parse(data));
     tenantsjson = JSON.parse(data);
    if(tenantsjson.length<1){
      tbody.innerHTML=`
       <tr>
          <td colspan="8" class="text-center">no records found</td>
       </tr>
      `;
    }else{
      let tenantsmap = tenantsjson.map((tenantitem)=>{
        return `
              <tr>
                              <td class="align-middle text-truncate text-center" style="font-size: 0.85rem;">${tenantitem.dateadded}</td>
                              <td class="align-middle">${tenantitem.housenumber}</td>
                              <td class="align-middle">${tenantitem.location}</td>
                              <td class="align-middle">${tenantitem.firstname}</td>
                              <td class="align-middle">${tenantitem.lastname}</td>
                              <td class="align-middle">${tenantitem.tel}</td>
                              <td class="align-middle">${tenantitem.email}</td>
                              <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                                 <div class="dropdown-menu" aria-labelledby="ddd">
                                  <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tenantInfo" id="tenantunidvalue">Info<input  value="${tenantitem.tenantunid}" hidden/></a>
                                  <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tenantEdit" id="tenantunidedit">Edit <input  value="${tenantitem.tenantunid}" hidden/></a>
                                 <!-- <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tenantRemove" id="tenantunidremove">Remove <input  value="${tenantitem.tenantunid}" hidden/></a>-->
                                 </div>
                              </td>
                          </tr>
        `;
      }).join(" ");
      console.log(tenantsmap);
      tbody.innerHTML=tenantsmap;
      //tenant info 
      const tenantunidvalue = document.querySelectorAll("#tenantunidvalue");
      tenantunidvalue.forEach((btn)=>{
          btn.addEventListener("click",(e)=>{
            const element=e.currentTarget.querySelector("input").value;
            let slicedata = tenantsjson.filter(function(item){
                  return item.tenantunid===element;
            });
            const tenantInfobody = document.querySelector("#tenantInfo .modal-dialog .modal-body .row");
            console.log(slicedata);
            //base url
            const baseurl ="http://localhost:8000/project/house%20management%20system/";
            const idlink = slicedata[0].idpath;
            const contractlink = slicedata[0].contractpath;
            const idcleanedPath = idlink.replace(/\.\.\//g, "");
            const contractcleanedPath = contractlink.replace(/\.\.\//g, "");
            const idPath = new URL(idcleanedPath, baseurl).href;
            const contractPath = new URL(contractcleanedPath, baseurl).href;
            
            //path url
            //fullpath
            //render this data to info modal
            tenantInfobody.innerHTML= `
                   <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>First name :</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].firstname}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>Last name :</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].lastname}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>Tel:</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].tel}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row g-0">
                    <div class="col-3">
                        <label>Email :</label>
                    </div>
                    <div class="col-9">
                        <label style="font-size: 0.8rem;">${slicedata[0].email}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>house:</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].housenumber}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>Location:</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].location}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>ID:</label>
                    </div>
                    <div class="col-9">
                         <a class="" href="${idPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row g-0">
                    <div class="col-3">
                        <label>contract:</label>
                    </div> 
                    <div class="col-9">
                        <a class="" href="${contractPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                        
                    </div>
                </div>
               </div>
               `;
          })
      });

      //edit info 
      const tenantunidedit = document.querySelectorAll("#tenantunidedit");
      tenantunidedit.forEach((btn)=>{
          btn.addEventListener("click",(e)=>{
            const element=e.currentTarget.querySelector("input").value;
            let slicedata = tenantsjson.filter(function(item){
                  return item.tenantunid===element;
            });
            const tenantInfobody = document.querySelector("#tenantEdit .modal-dialog .modal-body .row");
            console.log(slicedata);
            tenantuinid = slicedata[0].tenantunid;
            //base url
         
            //path url
            //fullpath
            //render this data to info modal
            tenantInfobody.innerHTML= `
                    <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="Fname" placeholder="name@example.com" value="${slicedata[0].firstname}" required>
                    <label for="email" class="form-label">First name</label>
                    <p class="fAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="Lname" placeholder="name@example.com" value="${slicedata[0].lastname}" required>
                    <label for="email" class="form-label">Last name</label>
                    <p class="lAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="tel" placeholder="name@example.com" value="${slicedata[0].tel}" required>
                    <label for="email" class="form-label">Tel</label>
                    <p class="phoneAlert"></p>
                </div>
            </div>
            <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" value="${slicedata[0].email}" required>
                    <label for="email" class="form-label">Email</label>
                    <p class="emailAlert"></p>
                </div>
            </div>
           <!-- <div class="col-12">
                <div class="form-floating mt-1 mb-3">
                    <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                    <label for="email" class="form-label">House number</label>
                    <p></p>
                </div>
            </div>-->
               `;
               const Fname= document.querySelector("#tenantEdit #Fname");
            const Lname= document.querySelector("#tenantEdit #Lname");
            const tel= document.querySelector("#tenantEdit #tel");
            const email= document.querySelector("#tenantEdit #email");

            const phoneAlert = document.querySelector("#tenantEdit  .phoneAlert");
            const emailAlert = document.querySelector("#tenantEdit  .emailAlert");
            const fAlert = document.querySelector(" #tenantEdit  .fAlert");
            const lAlert = document.querySelector("#tenantEdit  .lAlert");
            
            var changedfnamestate=false;
            var changedlnamestate=false;
            var changedemailstate=false;
            var changedtelstate=false;
            console.log(lAlert);
            tel.addEventListener("blur",()=>{
              const registerPhone = document.querySelector("#tenantEdit #tel").value;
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
            email.addEventListener("blur",()=>{
              const email = document.querySelector("#tenantEdit #email").value;
              var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
              if(!emailPattern.test(email)){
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
              const Fname = document.querySelector("#tenantEdit #Fname").value;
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
              const Lname = document.querySelector("#tenantEdit #Lname").value;
              if(!Lname){
                lAlert.style.display = "block";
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

                //add sava changes  check if there is any diference in data
          saveChanges.addEventListener("click",()=>{
            const saveChangesFname= document.querySelector("#tenantEdit #Fname").value;
            const saveChangesLname= document.querySelector("#tenantEdit #Lname").value;
            const saveChangestel= document.querySelector("#tenantEdit #tel").value;
            const saveChangesemail= document.querySelector("#tenantEdit #email").value;
          if (saveChangesLname != slicedata[0].lastname) {
             // console.log("Last name changed:", saveChangesLname);
              changedfnamestate=true;
          } else {
             // console.log("Last name is the same:", saveChangesLname);
              changedfnamestate=false;
          }

          if (saveChangesFname != slicedata[0].firstname) {
            //console.log("First name changed:", saveChangesFname, "from",slicedata[0].firstname);
            changedlnamestate=true;
           } else {
           //console.log("First name is the same:", saveChangesFname);
            changedlnamestate=false;
           }
          if (saveChangestel != slicedata[0].tel) {
             // console.log("Phone number changed:", saveChangestel);
              changedtelstate=true;
          } else {
            //  console.log("Phone number is the same:", saveChangestel);
              changedtelstate=false;
          }
          
          if (saveChangesemail != slicedata[0].email) {
             // console.log("Email changed:", saveChangesemail);
              changedemailstate=true;
          } else {
             // console.log("Email is the same:", saveChangesemail);
              changedemailstate=false;
          }
            //send data if there are changes
            if(changedfnamestate || changedlnamestate || changedtelstate || changedemailstate){
                     console.log("change detected");
                     $.ajax({
                      url:"../php/insert_database.php",
                      method:"POST",
                      data:{savechanges:true,
                        tenantuinid,
                        saveChangesFname,
                        saveChangesLname,
                        saveChangestel,
                        saveChangesemail
                      },
                      success:function(data){
                        if(data=="success"){
                          alertcontainer.style.display='block';
                          alert.innerHTML="changes saved";
                          alert.classList.add("show");
                          //alertcontainer.style.display = 'block';
                          setTimeout(function(){
                            alertcontainer.style.display='block';
                              alert.classList.remove("show");
                          },2000);
                          setTimeout(function(){
                            alertcontainer.style.display='none';
                              window.location.reload();
                          },2200);
                        }else{
                          alertcontainer.style.display='block';
                          alert.innerHTML="error updating info";
                          alert.classList.add("show");
                          //alertcontainer.style.display = 'block';
                          setTimeout(function(){
                            alertcontainer.style.display='block';
                              alert.classList.remove("show");
                          },2000);
                          setTimeout(function(){
                            alertcontainer.style.display='none';
                              window.location.reload();
                          },2200);
                        }
                      }
                     });
            }else{
              console.log("change not  detected");
            }
          });
          });
         
      });
      //remove tenant 
      const tenantunidremove = document.querySelectorAll("#tenantunidremove");
      tenantunidremove.forEach((btn)=>{
          btn.addEventListener("click",(e)=>{
            const element=e.currentTarget.querySelector("input").value;
            let slicedata = tenantsjson.filter(function(item){
                  return item.tenantunid===element;
            });
            const tenantInfobody = document.querySelector("#tenantInfo .modal-dialog .modal-body .row");
            console.log(slicedata);
            //path url
            //fullpath
            //render this data to info modal
            tenantInfobody.innerHTML= `
                   <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>First name :</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].firstname}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>Last name :</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].lastname}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>Tel:</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].tel}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row g-0">
                    <div class="col-3">
                        <label>Email :</label>
                    </div>
                    <div class="col-9">
                        <label style="font-size: 0.8rem;">${slicedata[0].email}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>house:</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].housenumber}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>Location:</label>
                    </div>
                    <div class="col-9">
                        <label>${slicedata[0].location}</label>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row">
                    <div class="col-3">
                        <label>ID:</label>
                    </div>
                    <div class="col-9">
                         <a class="" href="${idPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                    </div>
                </div>
               </div>
               <div class="col-12">
                <div class="row g-0">
                    <div class="col-3">
                        <label>contract:</label>
                    </div> 
                    <div class="col-9">
                        <a class="" href="${contractPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                        
                    </div>
                </div>
               </div>
               `;
          })
      });

    }

  }
});
    selectHousess.innerHTML=`<li class="dropdown-item" data-value="no option">no option</li>`;
  /*const selected = dropdown.querySelector(".dropdown-selected");
  const list = dropdown.querySelector(".dropdown-list");
  const items = list.querySelectorAll(".dropdown-item");*/
  dropdowncontainer.forEach((dropdown)=>{
    const selected = dropdown.querySelector(".dropdown-selected");
    const list = dropdown.querySelector(".dropdown-list");
    const items = list.querySelectorAll(".dropdown-item");

    selected.addEventListener("click",()=>{
      dropdown.classList.toggle("open");
    });

    items.forEach((item)=>{
      item.addEventListener("click",()=>{
        console.log(item.textContent);
        selected.innerHTML=item.textContent;
        dropdown.classList.remove("open");
      });
    });

    document.addEventListener("click",(event)=>{
      if(!dropdown.contains(event.target)){
        dropdown.classList.remove("open");

      }
    });
  });



  //get locations fron database
  $.ajax({
    url:"../php/insert_database.php",
    method:"POST",
    data:{
      locationData:true
    },
    success:function(data){
      let jsonData = JSON.parse(data);
      let mapped = jsonData.map((items)=>{
                return `
                <li class="dropdown-item" data-value="${items.location}">${items.location}
                  <input id="locationId" value="${items.locationunid}" hidden/>
                </li>
                `;
      }).join(" ");
     // console.log(mapped);
      selectLocationss.innerHTML=mapped;
      const list = document.querySelector("#selectLocationss");
      const listitems= list.querySelectorAll(".dropdown-item");
      const dropdowncontainer = document.querySelector(".dropdown-container");
      listitems.forEach((items)=>{
        items.addEventListener("click",()=>{
          datavalue=items.getAttribute("data-value");
          idvalue = items.querySelector("#locationId").value;
          selectDropdown.textContent = datavalue;
          dropdowncontainer.classList.remove("open");
           console.log(idvalue);
          if(!selectDropdown.textContent){
            //console.log("empty");
          }else{
            //console.log("not empty");
            // get data for houses 

            $.ajax({
              url:"../php/insert_database.php",
              method:"POST",
              data:{
                housedatalocation:true,
                idvalue
              },
              success:function(data){
                console.log(JSON.parse(data));
                //send this data to dropdown 2
                let houseData =  JSON.parse(data);
                let housmap = houseData.map((items)=>{
                   return `
                    <li class="dropdown-item" data-value="${items.house}">${items.house}
                  <input id="locationId" value="${items.no}" hidden/>
                    </li>
                   `;
                }).join(" ");
                console.log(housmap);
                if(houseData.length < 1){
                  selectHousess.innerHTML=`<li class="dropdown-item" "no option">no option</li>`;
                  houseDropdown.textContent ='no option';
                  housedatavalue='';
                }else{
                  selectHousess.innerHTML=housmap;
                  const list = document.querySelector("#selectHousess");
                  const listitems= list.querySelectorAll(".dropdown-item");
                  const downcontainer = document.querySelector(".dropdown-container");
                     listitems.forEach((items)=>{
                         items.addEventListener("click",(item)=>{
                          housedatavalue = items.getAttribute("data-value");
                         houseidvalue = items.querySelector("#locationId").value;
                         houseDropdown.textContent = housedatavalue;
                         item.currentTarget.parentElement.parentElement.classList.remove("open");
                       });
                   });
                }
              }
            })
          }
          console.log();
        });
      });
      
    }
  });
  //handle id files
  nationalId.addEventListener("change",()=>{
    console.log(nationalId.files);
    if(readContent(nationalId.files)==true){
			var file = nationalId.files[0];
			var blob = file.slice(0,file.size,file.type);
			var fileExt ='';
			var unid=create_UUID();
			console.log(file.type.indexOf('/'));
			console.log(file.type.slice((file.type.indexOf('/')+1),file.type.length));
			console.log(file.type.length);
			if(file.type.slice((file.type.indexOf('/')+1),file.type.length)=='jpeg' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='png' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='pdf' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='jpg'){
				//file extention ==jpg
				fileExt= file.type.slice((file.type.indexOf('/')+1),file.type.length);
			}else{
				fileExt=file.type.slice((file.type.indexOf('/')+1),file.type.length);
			}
			//check file size
			
			idnewName=unid+'.'+ fileExt;
			newFile = new File([blob],idnewName, {type: file.type});
			
			console.log(newFile.name);
			//console.log(file.type.length);
			
			
			//add file name to DOM 
			//uploadTxt.innerHTML = " ";
			//imageName.innerHTML = newName;
		}else{
			  alert("error procesing files");
		}
  });

  //handle contract files
  contract.addEventListener("change",()=>{
    console.log(contract.files);
    if(readContent(contract.files)==true){
			var file = contract.files[0];
			var blob = file.slice(0,file.size,file.type);
			var fileExt ='';
			var unid=create_UUID();
			console.log(file.type.indexOf('/'));
			console.log(file.type.slice((file.type.indexOf('/')+1),file.type.length));
			console.log(file.type.length);
			if(file.type.slice((file.type.indexOf('/')+1),file.type.length)=='jpeg' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='png' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='pdf' || file.type.slice((file.type.indexOf('/')+1),file.type.length)=='jpg'){
				//file extention ==jpg
				fileExt= file.type.slice((file.type.indexOf('/')+1),file.type.length);
			}else{
				fileExt=file.type.slice((file.type.indexOf('/')+1),file.type.length);
			}
			//check file size
			
			contractnewName=unid+'.'+ fileExt;
			newFile = new File([blob],contractnewName, {type: file.type});
			
			console.log(newFile.name);
			//console.log(file.type.length);
			
			
			//add file name to DOM 
			//uploadTxt.innerHTML = " ";
			//imageName.innerHTML = newName;
		}else{
			  alert("error procesing files");
		}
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

  email.addEventListener("blur",()=>{
    const email = document.querySelector("#email").value;
    var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if(!emailPattern.test(email)){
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
  
  //chek inputs 
  addTenants.addEventListener("click",(event)=>{
    
   // event.preventDefault();
   
   
   if(event.target.id==="addTenants"){
    
  
    if(nationalId.files.length>0){
      idState=true;
    }else{
      idState=false;
    }
    
    if(contract.files.length>0){
      contractState=true;
    }else{
      contractState=false;
    }
    //location
    if(datavalue!=''){
      datavaluestate=true;
    }else{
      datavaluestate=false;
    }
    if(idvalue!=''){
      idvaluestate=true;
    }else{
      idvaluestate=false;
    }
    //house
    if(housedatavalue!=''){
      housedatavaluestate=true;
    }else{
      housedatavaluestate=false;
    }
    console.log(housedatavalue);
    //check all states 
    if(idState==true && contractState==true && datavaluestate==true & idvaluestate==true && housedatavaluestate==true && emailState==true && telState==true && fState==true && lState==true){
     console.log("send data");
     event.target.setAttribute('disabled', true);
     const formData = new FormData();
     formData.append("contractfile",contract.files[0]);
     formData.append("contractname",contractnewName);
     formData.append("idfile",nationalId.files[0]);
     formData.append("idname",idnewName);
     formData.append("houselocation",datavalue);
     formData.append("houselocationid",idvalue);
     formData.append("housenuber",housedatavalue);
     formData.append("tel",tel.value);
     formData.append("email",email.value);
     formData.append("fname",Fname.value);
     formData.append("lname",Lname.value);
     $.ajax({
      url:"../php/insert_database.php",
      method:"POST",
      data: formData,
      processData: false,
      contentType: false,
      success:function(data){
         console.log(data);
         if(data=="success updating"){
          
          alertcontainer.style.display='block';
                        alert.innerHTML="tenant added succesfully";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },2000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                            window.location.reload();
                        },2200);

         }else{
          alertcontainer.style.display='block';
                        alert.innerHTML="an error occured";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },2000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                           // window.location.reload();
                        },2200);
         }
      }
     });
    }else{
      
      alertcontainer.style.display='block';
                        alert.innerHTML="fill all the details in the form";
                        alert.classList.add("show");
                        //alertcontainer.style.display = 'block';
                        setTimeout(function(){
                          alertcontainer.style.display='block';
                            alert.classList.remove("show");
                        },2000);
                        setTimeout(function(){
                          alertcontainer.style.display='none';
                           // window.location.reload();
                        },2200);
                       
    }
   }
    
  });


  //get locations fron database
  $.ajax({
   url:"../php/insert_database.php",
   method:"POST",
   data:{
     locationData:true
   },
   success:function(data){
     let jsonData = JSON.parse(data);
     //console.log(jsonData);
     let mapped = jsonData.map((items)=>{
               return `
               <li  data-value="${items.location}">${items.location}
                 <input id="locationId" value="${items.locationunid}" hidden/>
               </li>
               `;
     }).join(" ");
    // console.log(mapped);
    selectlocation.innerHTML=mapped;
     const list = document.querySelector("#selectlocation");
     const listitems= list.querySelectorAll("li");
     const selectdiv = document.querySelector(".selectdiv");
     listitems.forEach((items)=>{
       items.addEventListener("click",()=>{
         datavalue=items.getAttribute("data-value");
         idvalue = items.querySelector("#locationId").value;
         const holdervalue = document.querySelector(".holdervalue");
         holdervalue.textContent = datavalue;
         selectdiv.classList.remove("open");
          console.log(idvalue);
         if(!holdervalue.textContent){
           //console.log("empty");
         }else{
           //console.log("not empty");
           // get data for houses 

           $.ajax({
             url:"../php/insert_database.php",
             method:"POST",
             data:{
               housedatalocationall:true,
               idvalue
             },
             success:function(data){
               console.log(JSON.parse(data));
               //send this data to dropdown 2
               let houseData =  JSON.parse(data);
               let housmap = houseData.map((items)=>{
                  return `
                   <li  data-value="${items.house}">${items.house}
                 <input id="locationId" value="${items.no}" hidden/>
                   </li>
                  `;
               }).join(" ");
               console.log(idvalue);
               if(houseData.length < 1){
                 selecthouses.innerHTML=`<li  "no option">no option</li>`;
                 //holdervalue.textContent ='no option';
                 housedatavalue='';
               }else{
                  selecthouses.innerHTML=housmap;
                 const list = document.querySelector("#selecthouses");
                 const listitems= list.querySelectorAll("li");
                 const selectdiv = document.querySelector(".selectdiv");
                    listitems.forEach((items)=>{
                        items.addEventListener("click",(item)=>{
                         housedatavalue = items.getAttribute("data-value");
                        houseidvalue = items.querySelector("#locationId").value;
                        //holdervalue.textContent = housedatavalue;
                        console.log(item.currentTarget.parentElement.parentElement);
                        const elements = item.currentTarget.parentElement.parentElement;
                        const maincontet = elements.querySelector(".selectdiv");
                        elements.querySelector(".holdervalue").textContent=housedatavalue;
                        elements.classList.remove("open");
                      });
                  });
               }
             }
           });
         }
        });
     });
    }
  });

  selectdiv.forEach((dropdown)=>{
    const holder = dropdown.querySelector(".holder");
    const holdervalue = dropdown.querySelector(".holdervalue");
    const list = dropdown.querySelector(".dropdownn");
    const items = list.querySelectorAll("li");
    console.log(list);
   /* items.forEach((items)=>{
     items.addEventListener("click",(e)=>{
        console.log(e.currentTarget);
        holdervalue.innerHTML=e.currentTarget.textContent;
        dropdown.classList.remove("open");
     });
    });*/
    holder.addEventListener("click",()=>{
     dropdown.classList.toggle("open");
    });
    document.addEventListener("click",(event)=>{
     if(!dropdown.contains(event.target)){
        dropdown.classList.remove("open");
     }
    });
  });
  
  searchbtn.addEventListener("click",(event)=>{
console.log(tenantsjson);
if(housedatavalue && idvalue ){
  let filterdata = tenantsjson.filter((items)=>{
    return items.locationunid === idvalue && items.housenumber=== housedatavalue;
  });
  console.log(filterdata);
  if(filterdata.length>0){
    tbody.innerHTML = `
      <tr>
                              <td class="align-middle text-truncate text-center" style="font-size: 0.85rem;">${filterdata[0].dateadded}</td>
                              <td class="align-middle">${filterdata[0].housenumber}</td>
                              <td class="align-middle">${filterdata[0].location}</td>
                              <td class="align-middle">${filterdata[0].firstname}</td>
                              <td class="align-middle">${filterdata[0].lastname}</td>
                              <td class="align-middle">${filterdata[0].tel}</td>
                              <td class="align-middle">${filterdata[0].email}</td>
                              <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                                 <div class="dropdown-menu" aria-labelledby="ddd">
                                  <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tenantInfo" id="tenantunidvalue">Info<input  value="${filterdata[0].tenantunid}" hidden/></a>
                                  <a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tenantEdit" id="tenantunidedit">Edit <input  value="${filterdata[0].tenantunid}" hidden/></a>
                                  <!--<a class="dropdown-item" data-bs-toggle="modal" data-bs-target="#tenantRemove" id="tenantunidremove">Remove <input  value="${filterdata[0].tenantunid}" hidden/></a>-->
                                 </div>
                              </td>
                          </tr>
  `;
   //tenant info 
   const tenantunidvalue = document.querySelector("#tenantunidvalue");
    tenantunidvalue.addEventListener("click",(e)=>{
         const element=e.currentTarget.querySelector("input").value;
         let slicedata = tenantsjson.filter(function(item){
               return item.tenantunid===element;
         });
         const tenantInfobody = document.querySelector("#tenantInfo .modal-dialog .modal-body .row");
         console.log(slicedata);
         //base url
         const baseurl ="http://localhost:8000/project/house%20management%20system/";
         const idlink = slicedata[0].idpath;
         const contractlink = slicedata[0].contractpath;
         const idcleanedPath = idlink.replace(/\.\.\//g, "");
         const contractcleanedPath = contractlink.replace(/\.\.\//g, "");
         const idPath = new URL(idcleanedPath, baseurl).href;
         const contractPath = new URL(contractcleanedPath, baseurl).href;
         
         //path url
         //fullpath
         //render this data to info modal
         tenantInfobody.innerHTML= `
                <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>First name :</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].firstname}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>Last name :</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].lastname}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>Tel:</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].tel}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row g-0">
                 <div class="col-3">
                     <label>Email :</label>
                 </div>
                 <div class="col-9">
                     <label style="font-size: 0.8rem;">${slicedata[0].email}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>house:</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].housenumber}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>Location:</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].location}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>ID:</label>
                 </div>
                 <div class="col-9">
                      <a class="" href="${idPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row g-0">
                 <div class="col-3">
                     <label>contract:</label>
                 </div> 
                 <div class="col-9">
                     <a class="" href="${contractPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                     
                 </div>
             </div>
            </div>
            `;
       });
   

   //edit info 
   const tenantunidedit = document.querySelector("#tenantunidedit");
    tenantunidedit.addEventListener("click",(e)=>{
         const element=e.currentTarget.querySelector("input").value;
         let slicedata = tenantsjson.filter(function(item){
               return item.tenantunid===element;
         });
         const tenantInfobody = document.querySelector("#tenantEdit .modal-dialog .modal-body .row");
         console.log(slicedata);
         tenantuinid = slicedata[0].tenantunid;
         //base url
      
         //path url
         //fullpath
         //render this data to info modal
         tenantInfobody.innerHTML= `
                 <div class="col-12">
             <div class="form-floating mt-1 mb-3">
                 <input type="email" class="form-control" name="email" id="Fname" placeholder="name@example.com" value="${slicedata[0].firstname}" required>
                 <label for="email" class="form-label">First name</label>
                 <p class="fAlert"></p>
             </div>
         </div>
         <div class="col-12">
             <div class="form-floating mt-1 mb-3">
                 <input type="email" class="form-control" name="email" id="Lname" placeholder="name@example.com" value="${slicedata[0].lastname}" required>
                 <label for="email" class="form-label">Last name</label>
                 <p class="lAlert"></p>
             </div>
         </div>
         <div class="col-12">
             <div class="form-floating mt-1 mb-3">
                 <input type="email" class="form-control" name="email" id="tel" placeholder="name@example.com" value="${slicedata[0].tel}" required>
                 <label for="email" class="form-label">Tel</label>
                 <p class="phoneAlert"></p>
             </div>
         </div>
         <div class="col-12">
             <div class="form-floating mt-1 mb-3">
                 <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" value="${slicedata[0].email}" required>
                 <label for="email" class="form-label">Email</label>
                 <p class="emailAlert"></p>
             </div>
         </div>
        <!-- <div class="col-12">
             <div class="form-floating mt-1 mb-3">
                 <input type="email" class="form-control" name="email" id="email" placeholder="name@example.com" required>
                 <label for="email" class="form-label">House number</label>
                 <p></p>
             </div>
         </div>-->
            `;
            const Fname= document.querySelector("#tenantEdit #Fname");
         const Lname= document.querySelector("#tenantEdit #Lname");
         const tel= document.querySelector("#tenantEdit #tel");
         const email= document.querySelector("#tenantEdit #email");

         const phoneAlert = document.querySelector("#tenantEdit  .phoneAlert");
         const emailAlert = document.querySelector("#tenantEdit  .emailAlert");
         const fAlert = document.querySelector(" #tenantEdit  .fAlert");
         const lAlert = document.querySelector("#tenantEdit  .lAlert");
         
         var changedfnamestate=false;
         var changedlnamestate=false;
         var changedemailstate=false;
         var changedtelstate=false;
         console.log(lAlert);
         tel.addEventListener("blur",()=>{
           const registerPhone = document.querySelector("#tenantEdit #tel").value;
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
         email.addEventListener("blur",()=>{
           const email = document.querySelector("#tenantEdit #email").value;
           var emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
           if(!emailPattern.test(email)){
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
           const Fname = document.querySelector("#tenantEdit #Fname").value;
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
           const Lname = document.querySelector("#tenantEdit #Lname").value;
           if(!Lname){
             lAlert.style.display = "block";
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

             //add sava changes  check if there is any diference in data
       saveChanges.addEventListener("click",()=>{
         const saveChangesFname= document.querySelector("#tenantEdit #Fname").value;
         const saveChangesLname= document.querySelector("#tenantEdit #Lname").value;
         const saveChangestel= document.querySelector("#tenantEdit #tel").value;
         const saveChangesemail= document.querySelector("#tenantEdit #email").value;
       if (saveChangesLname != slicedata[0].lastname) {
          // console.log("Last name changed:", saveChangesLname);
           changedfnamestate=true;
       } else {
          // console.log("Last name is the same:", saveChangesLname);
           changedfnamestate=false;
       }

       if (saveChangesFname != slicedata[0].firstname) {
         //console.log("First name changed:", saveChangesFname, "from",slicedata[0].firstname);
         changedlnamestate=true;
        } else {
        //console.log("First name is the same:", saveChangesFname);
         changedlnamestate=false;
        }
       if (saveChangestel != slicedata[0].tel) {
          // console.log("Phone number changed:", saveChangestel);
           changedtelstate=true;
       } else {
         //  console.log("Phone number is the same:", saveChangestel);
           changedtelstate=false;
       }
       
       if (saveChangesemail != slicedata[0].email) {
          // console.log("Email changed:", saveChangesemail);
           changedemailstate=true;
       } else {
          // console.log("Email is the same:", saveChangesemail);
           changedemailstate=false;
       }
         //send data if there are changes
         if(changedfnamestate || changedlnamestate || changedtelstate || changedemailstate){
                  console.log("change detected");
                  $.ajax({
                   url:"../php/insert_database.php",
                   method:"POST",
                   data:{savechanges:true,
                     tenantuinid,
                     saveChangesFname,
                     saveChangesLname,
                     saveChangestel,
                     saveChangesemail
                   },
                   success:function(data){
                     if(data=="success"){
                       alertcontainer.style.display='block';
                       alert.innerHTML="changes saved";
                       alert.classList.add("show");
                       //alertcontainer.style.display = 'block';
                       setTimeout(function(){
                         alertcontainer.style.display='block';
                           alert.classList.remove("show");
                       },2000);
                       setTimeout(function(){
                         alertcontainer.style.display='none';
                           window.location.reload();
                       },2200);
                     }else{
                       alertcontainer.style.display='block';
                       alert.innerHTML="error updating info";
                       alert.classList.add("show");
                       //alertcontainer.style.display = 'block';
                       setTimeout(function(){
                         alertcontainer.style.display='block';
                           alert.classList.remove("show");
                       },2000);
                       setTimeout(function(){
                         alertcontainer.style.display='none';
                           window.location.reload();
                       },2200);
                     }
                   }
                  });
         }else{
           console.log("change not  detected");
         }
       });
       });
      
   
   //remove tenant 
   const tenantunidremove = document.querySelectorAll("#tenantunidremove");
       btn.addEventListener("click",(e)=>{
         const element=e.currentTarget.querySelector("input").value;
         let slicedata = tenantsjson.filter(function(item){
               return item.tenantunid===element;
         });
         const tenantInfobody = document.querySelector("#tenantInfo .modal-dialog .modal-body .row");
         console.log(slicedata);
         //path url
         //fullpath
         //render this data to info modal
         tenantInfobody.innerHTML= `
                <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>First name :</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].firstname}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>Last name :</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].lastname}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>Tel:</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].tel}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row g-0">
                 <div class="col-3">
                     <label>Email :</label>
                 </div>
                 <div class="col-9">
                     <label style="font-size: 0.8rem;">${slicedata[0].email}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>house:</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].housenumber}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>Location:</label>
                 </div>
                 <div class="col-9">
                     <label>${slicedata[0].location}</label>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row">
                 <div class="col-3">
                     <label>ID:</label>
                 </div>
                 <div class="col-9">
                      <a class="" href="${idPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                 </div>
             </div>
            </div>
            <div class="col-12">
             <div class="row g-0">
                 <div class="col-3">
                     <label>contract:</label>
                 </div> 
                 <div class="col-9">
                     <a class="" href="${contractPath}"><i class="fa fa-link" aria-hidden="true"></i></a>
                     
                 </div>
             </div>
            </div>
            `;
       });
   

  }else{
    tbody.innerHTML = `
      <td>
             <tr colspan="8">No results found<tr>
             <td>
    `;
  }
}
  });
});

