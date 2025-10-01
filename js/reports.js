   addEventListener("DOMContentLoaded",()=>{
   const startDate = document.querySelector("#startDate");
    const endDate = document.querySelector("#endDate");
    const searchbtn = document.querySelector("#searchbtn");
    const downloadbtn = document.querySelector("#downloadbtn");
    const tbody = document.querySelector("tbody");
    const thead = document.querySelector("thead");

    // const dropdown = document.querySelector(".dropdown-container");
    // const selected = dropdown.querySelector(".dropdown-selected");
    // const list = dropdown.querySelector(".dropdown-list");
    // const items = list.querySelectorAll(".dropdown-item");
    const filterTypeLocation = document.querySelector("#filterTypeLocation");
    const filterType = document.querySelector("#filterType");
    

    var startDatevalue='';
    var endDatevalue='';
    var filterTypeLocationvalue='';
    var filterTypevalue='';
    var startdatestatus=false;
    var enddatestatus=false;
    var filterTypeLocationstatus=false;
    var filterTypestatus=false;
    var arrydata='';
    $.ajax({
      url:"insert_database.php",
      method:"POST",
      data:{
        locationData:true
      },
      success:(data)=>{
        const jsonData = JSON.parse(data);
        console.log(jsonData);
        const maped = `
        <option value="">select</option>
        <option value="All">All</option>
        ${jsonData.map(items=>{
          return `
           <option value="${items.locationunid}">${items.location}</option>
          `;
        }).join("")}
        `;

        console.log(maped);
        filterTypeLocation.innerHTML=maped;
        
       
      }
    });
    filterTypeLocation.addEventListener("change",()=>{
      console.log();
      filterTypeLocationvalue=filterTypeLocation.value;
      if(filterTypeLocationvalue!=''){
        filterTypeLocationstatus=true;
      }else{
        filterTypeLocationstatus=false;
      }
    });
    filterType.addEventListener("change",()=>{
      filterTypevalue=filterType.value;
      if(filterTypevalue!=''){
        filterTypestatus=true;
      }else{
        filterTypestatus=false;
      }
    });
    startDate.addEventListener("change",(e)=>{
        console.log(e.currentTarget.value);
        startDatevalue=e.currentTarget.value; 
        if(startDatevalue!=''){
          startdatestatus=true;
        }else{
          startdatestatus=false;
        }
        
    });
    endDate.addEventListener("change",(e)=>{
      endDatevalue=e.currentTarget.value;
        if(endDatevalue!=''){
          enddatestatus=true;
        }else{
          enddatestatus=false;
        }
    });

    searchbtn.addEventListener("click",()=>{
      console.log("search clickes",startdatestatus,enddatestatus,filterTypeLocationstatus,filterTypestatus);
        if(startdatestatus && enddatestatus && filterTypeLocationstatus && filterTypestatus){
            console.log(startDatevalue," ",endDatevalue); 
            console.log(filterTypeLocationvalue,filterTypevalue);
            $.ajax({
                url:"../php/insert_database.php",
                method:"POST",
                data:{   
                    reportssearch:true,
                    startDatevalue,
                    endDatevalue,
                    filterTypeLocationvalue,
                    filterTypevalue
                },
                success:(data)=>{
                  console.log(data);
                    jsondata = data;
                     arrydata = JSON.parse(data);
                     console.log(filterTypevalue);
                     if(filterTypevalue=="tenantspayments"){
                        thead.innerHTML=`
                          <tr>
                              <th scope="col" class="h9">tenant unid </th>
                              <th scope="col" class="h9">Location unid </th>
                              <th scope="col" class="h9">house number</th>
                              <th scope="col">Payment date</th>
                              <th scope="col" class="h9">amount </th>
                              <th scope="col" class="h9">method of payment</th>
                              <th scope="col">auhorised by</th>
                              
                          </tr>
                        `;
                        if(arrydata.length<1){
                        tbody.innerHTML= `<td colspan="5" class="text-center">no data found</td>`;
                        }else{
                          let mappeddata = arrydata.map((items)=>{
                            return `
                              <tr>
                                <td>${items.tenantunid}</td>
                                <td>${items.locationUnid}</td>
                                <td>${items.hse}</td>
                                <td>${items.eventdate}</td>
                                <td>${items.amountpaid}</td>
                                <td>${items.methodofpayment}</td>
                                <td>${items.outhorisedby}</td>
                              </tr>
                            `;
                        }).join(" ");
  
                        tbody.innerHTML= mappeddata;
                        }
                        
                     }else if(filterTypevalue=="tenantsArrears"){
                      thead.innerHTML=`
                          <tr>
                              <th scope="col" class="h9">Tenant unid </th>
                              <th scope="col" class="h9">Location unid </th>
                              <th scope="col">Arrers date</th>
                              <th scope="col" class="h9">amount </th>
                              
                          </tr>
                        `;
                        if(arrydata.length<1){
                        tbody.innerHTML= `<td colspan="5" class="text-center">no data found</td>`;
                        }else{
                          let mappeddata = arrydata.map((items)=>{
                            return `
                              <tr>
                                <td>${items.tenantunid}</td>
                                <td>${items.locationUnid}</td>
                                <td>${items.eventdate}</td>
                                <td>${items.arrears}</td>
                              </tr>
                            `;
                        }).join(" ");
  
                        tbody.innerHTML= mappeddata;
                        }
                     }
                     else if(filterTypevalue=="tenantsMaintenance"){
                      thead.innerHTML=`
                          <tr>
                              <th scope="col" class="h9">Tenant unid </th>
                              <th scope="col" class="h9">Location unid </th>
                              <th scope="col" class="h9">Request</th>
                              <th scope="col" class="h9">Date posted</th>
                              <th scope="col">Status</th>
                              
                          </tr>
                        `;
                        if(arrydata.length<1){
                        tbody.innerHTML= `<td colspan="5" class="text-center">no data found</td>`;
                        }else{
                          let mappeddata = arrydata.map((items)=>{
                            return `
                              <tr>
                                <td>${items.tenantunid}</td>
                                <td>${items.locationUnid}</td>
                                <td>${items.maintainanceRequest}</td>
                                <td>${items.eventdate}</td>
                                <td>${items.status}</td>
                              </tr>
                            `;
                        }).join(" ");
  
                        tbody.innerHTML= mappeddata;
                        }
                     }else if(filterTypevalue=="tenantsComplaints"){
                      thead.innerHTML=`
                          <tr>
                              <th scope="col" class="h9">Tenant unid </th>
                              <th scope="col" class="h9">Location unid </th>
                              <th scope="col">Complaint</th>
                              <th scope="col" class="h9">Date posted </th>
                              <th scope="col" class="h9">Status</th>
                              
                          </tr>
                        `;
                        if(arrydata.length<1){
                        tbody.innerHTML= `<td colspan="5" class="text-center">no data found</td>`;
                        }else{
                          let mappeddata = arrydata.map((items)=>{
                            return `
                              <tr>
                                <td>${items.tenantunid}</td>
                                <td>${items.locationUnid}</td>
                                <td>${items.complaint}</td>
                                <td>${items.eventdate}</td>
                                <td>${items.status}</td>
                              </tr>
                            `;
                        }).join(" ");
  
                        tbody.innerHTML= mappeddata;
                        }
                     }else{
                      thead.innerHTML=`<td colspan="5" class="text-center">no data found</td>`;
                      tbody.innerHTML=``;
                     }
                    
                },
                error:(xhr,status,error)=>{
                  console.log(error)
                }
            });
        }
        
    });
    downloadbtn.addEventListener("click",()=>{
       console.log(arrydata);
        //check if json data is not empty
        if(arrydata.length<1){
            //dont export
            console.log("empty");
        }else{
        // Convert JSON data to a worksheet
        
          // Export this cleaned data to Excel
          const worksheet = XLSX.utils.json_to_sheet(arrydata);
          const workbook = XLSX.utils.book_new();
          XLSX.utils.book_append_sheet(workbook, worksheet, 'Payments');
          XLSX.writeFile(workbook, 'tenant_payments.xlsx');
        }
    });

    
   
  //   items.forEach(item => {
  //       console.log(item);
  //     item.addEventListener("click", function () {
  //       // Access the hidden input inside the clicked item
  //      console.log("clicked");
  //       const datavalue = item.getAttribute("data-value");

        
  //       selected.textContent = datavalue;
        
  //       dropdown.classList.remove("open");
        
  //     });
  //   });

  // // Toggle dropdown on click
  // selected.addEventListener("click", function() {
  //   dropdown.classList.toggle("open");
  //   console.log("clicked");
  // });

  // // Close dropdown if clicked outside
  // document.addEventListener("click", function(event) {
  //   if (!dropdown.contains(event.target)) {
  //     dropdown.classList.remove("open");
  //   }
  // });


});
