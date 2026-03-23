$(document).ready(function(){

    loadData();

    $("#customerForm").submit(function(e){
        e.preventDefault();
        saveCustomer();
    });

});

function saveCustomer(){
    $.post("save.php", {
        customer_id: $("#customer_id").val(),
        name: $("#name").val(),
        contact_no: $("#contact_no").val(),
        address: $("#address").val(),
        customer_type: $("#customer_type").val()
    }, function(response){
        $("#result").html(response);
        loadData();
        $("#customerForm")[0].reset();
    });
}

function loadData(){
    $.get("display.php", function(response){

        let data = JSON.parse(response);
        let output = "";

        for(let i=0; i<data.length; i++){
            output += "<tr>";
            output += "<td>"+data[i].customer_id+"</td>";
            output += "<td>"+data[i].name+"</td>";
            output += "<td>"+data[i].contact_no+"</td>";
            output += "<td>"+data[i].address+"</td>";
            output += "<td>"+data[i].customer_type+"</td>";
            output += "<td>";
            output += "<button onclick=\"deleteCustomer('"+data[i].customer_id+"')\">Delete</button>";
            output += "</td>";
            output += "</tr>";
        }

        $("#customerTable").html(output);
    });
}

function deleteCustomer(id){
    $.post("delete.php", {customer_id:id}, function(response){
        $("#result").html(response);
        loadData();
    });
}