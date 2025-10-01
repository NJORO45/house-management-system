function updateStatus(trackingNumber,status){
    $.ajax({
        url:"../php/insert_database.php",
        method:"POST",
        data:{
            maintainancetrackingUpdate:true,
            trackingNumber,
            status
        },
        success:(data)=>{
            if(data=="success"){
                setTimeout(()=>{
                    window.location.reload();
                },500);
            }
        },
        error:(error)=>{
            console.log(error);
        }
    });
}
addEventListener("DOMContentLoaded",()=>{
    const tbody = document.querySelector("tbody");
    $.ajax({
        url:"../php/insert_database.php",
        method:"POST",
        data:{
            fetchMaintainance:true
        },
        success:(data)=>{
            const jsonData = JSON.parse(data);
            console.log(jsonData);
            if(jsonData.length<1){
                tbody.innerHTML =`<tr><td> no records found</td></tr>`
            }else{
                const mapedData = jsonData.map((items)=>{
                    return `
                     <tr>
                                <td>${items.eventdate}</td>
                                <td>${items.locationUnid}</td>
                                <td>${items.hseNo}</td>
                                <td>${items.maintainanceRequest}</td>
                                <td>${items.status}</td>
                                <td><button class="btn btn-sm btn-info dropdown-toggle" id="ddd" data-bs-toggle="dropdown" aria-haspopup="true" ria-expanded="false">Action</button>
                                     <div class="dropdown-menu" aria-labelledby="ddd">
                                      <a class="dropdown-item" data-set="${items.trackingNumber}"  id="inprogress">inprogress</a>
                                      <a class="dropdown-item" data-set="${items.trackingNumber}"  id="appproved">approved </a>
                                      <a class="dropdown-item"  data-set="${items.trackingNumber}" id="pending">pending </a>
                                     </div>
                                  </td>
                     </tr>
                    `;
                }).join(" ");
                //console.log(mapedData);
                tbody.innerHTML=mapedData;
            }
            
            const inprogress = document.querySelectorAll("#inprogress");
            const appproved = document.querySelectorAll("#appproved");
            const pending = document.querySelectorAll("#pending");
            inprogress.forEach(btn=>{
                btn.addEventListener("click",(event)=>{
                    console.log(event.target.dataset.set);
                    let trackingNumber = event.target.dataset.set;
                    let status= "inprogress";
                    updateStatus(trackingNumber,status)

                });
            });
            appproved.forEach(btn=>{
                btn.addEventListener("click",(event)=>{
                    console.log(event.target.dataset.set);
                    let trackingNumber = event.target.dataset.set;
                    let status= "appproved";
                    updateStatus(trackingNumber,status)

                });
            });
            pending.forEach(btn=>{
                btn.addEventListener("click",(event)=>{
                    console.log(event.target.dataset.set);
                    let trackingNumber = event.target.dataset.set;
                    let status= "pending";
                    updateStatus(trackingNumber,status)

                });
            });
        },
        error:(error)=>{
            console.log(error);
        }
    });
});
