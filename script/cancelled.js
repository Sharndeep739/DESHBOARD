
$(document).ready(function(){


    // Auto-update Tracking Status
    $(".tracking").change(function(){
        var order_id = $(this).data("id");
        var tracking_status = $(this).val();

        // Tracking update
    $.post("actions/update_order.php", {id: order_id,status: tracking_status});
    });
    // Complete button
$(".complete-btn").click(function(){
    var id = $(this).data("id");

    $.post("actions/update_order.php", {
        id: id,
        order_state: "Delivered"
    }, function(){
        location.reload(); // refresh to update count
    });
});

// Cancel button
$(".cancel-btn").click(function(){
    var id = $(this).data("id");

    $.post("actions/update_order.php", {
        id: id,
        order_state: "Cancelled"
    }, function(){
        location.reload();
    });
});

});

$(".complete-btn, .cancel-btn").click(function(){
    var btn = $(this);
    var row = btn.closest("tr");
    var id = btn.data("id");

    $.post("actions/update_order.php", {
        id: id,
        order_state: btn.hasClass("complete-btn") ? "Delivered" : "Cancelled"
    }, function(){

        // buttons disable
        row.find(".complete-btn, .cancel-btn").prop("disabled", true);

        // 🔥 dropdown disable
        row.find(".tracking").prop("disabled", true);

        // UI effect
        row.css("opacity", "0.6");

    });
});

//dete l pring in compte page
$("#delete-all").click(function(){

    if(confirm("Delete all completed orders?")){
        $.post("actions/delete_all_cancelled.php", function(){
            location.reload();
        });
    }

});
//print
$("#print-all").click(function(){
    var content = $("table").html();

    var win = window.open("");
    win.document.write("<table border='1'>" + content + "</table>");
    win.print();
    win.close();
});