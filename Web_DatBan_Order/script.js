var gio = new Date().getHours();
var chao = "";
if(gio<12){
    chao = "Chào buổi sáng!";
}
else if(gio>=12 && gio<18){
    chao = "Chào buổi trưa!";
}
else{
    chao = "Chào buổi tối!";
}
document.getElementsByClassName("chao")[0].innerHTML= chao;

var soMon = 0;
var tongTien = 0;
function datMon(gia) {
    var x = Number(gia);  
    soMon++;
    tongTien += x;
    document.getElementById("gioHang").innerHTML =
        "Đã chọn: " + soMon + " món, tổng " + tongTien.toLocaleString("vi-VN") + "đ";
}

var cheDo = true;
function doiCheDo() {
    if (cheDo) {
        document.body.style.backgroundColor = "#2F2C38";
        document.body.style.color = "white";
        cheDo = false;
    } else {
        document.body.style.backgroundColor = "white";
        document.body.style.color = "black";
        cheDo = true;
    }
}

function kiemTraForm() {
    var hoTen = document.getElementById("hoTen").value.trim();
    var sdt = document.getElementById("sdt").value.trim();
    var ngayDen = document.getElementById("ngayDen").value;

    if (hoTen === "") {
        alert("Vui lòng nhập họ tên!");
        return; 
    }
    if (sdt === "") {
        alert("Vui lòng nhập số điện thoại!");
        return;
    }
    if (ngayDen === "") {
        alert("Vui lòng chọn ngày đến!");
        return;
    }

    if (sdt.charAt(0) !== '0' || sdt.length !== 10 || isNaN(sdt)) {
        alert("Số điện thoại không hợp lệ!");
        return;
    }
    var homNay = new Date();
    homNay.setHours(0, 0, 0, 0); 
    var ngayChon = new Date(ngayDen);
    if (ngayChon < homNay) {
        alert("Ngày đến không được ở quá khứ! Vui lòng chọn lại ngày.");
        return;
    }
    alert("Đặt bàn thành công!");
}