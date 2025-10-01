   const startDate = document.querySelector("#startDate");
    const endDate = document.querySelector("#endDate");
    const searchbtn = document.querySelector("#searchbtn");
    const downloadbtn = document.querySelector("#downloadbtn");
    const tbody = document.querySelector("tbody");
    var startDatevalue='';
    var endDatevalue='';
    var startdatestatus=false;
    var enddatestatus=false;
    var arrydata='';
    startDate.addEventListener("change",(e)=>{
        console.log(e.currentTarget.value);
        startDatevalue=e.currentTarget.value;
        startdatestatus=true;
    });
    endDate.addEventListener("change",(e)=>{
        console.log(e.currentTarget.value);
        endDatevalue=e.currentTarget.value;
        enddatestatus=true;
    });
    searchbtn.addEventListener("click",()=>{
        if(startDatevalue && endDatevalue){
            console.log(startDatevalue," ",endDatevalue); 
            $.ajax({
                url:"../php/insert_database.php",
                method:"POST",
                data:{
                    reportssearch:true,
                    startDatevalue,
                    endDatevalue
                },
                success:(data)=>{
                    jsondata = data;
                     arrydata = JSON.parse(data);
                    let mappeddata = arrydata.map((items)=>{
                        return `
                           <tr>
                             <td>${items.tenantunid}</td>
                             <td>${items.paymentdate}</td>
                             <td>${items.amountpaid}</td>
                             <td>${items.methodofpayment}</td>
                             <td>${items.outhorisedby}</td>
                           </tr>
                        `;
                    }).join(" ");

                    tbody.innerHTML= mappeddata;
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

    
