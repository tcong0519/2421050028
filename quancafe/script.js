// Câu 7: lời chào theo giờ
var gio = new Date().getHours();
var chao = "Chào buổi tối!";
if (gio < 12) chao = "Chào buổi sáng!";
else if (gio < 18) chao = "Chào buổi chiều!";
document.getElementById("loiChao").innerHTML = chao;

// Câu 8: đặt món, cộng dồn
var soMon = 0;
var tongTien = 0;
function datMon(gia) {
    soMon++;
    tongTien += gia;
    document.getElementById("gioHang").innerHTML =
        "Đã chọn: " + soMon + " món, tổng " + tongTien.toLocaleString("vi-VN") + "đ";
}

// Câu 9: kiểm tra form
function kiemTra() {
    var hoTen = document.getElementById("hoTen").value.trim();
    var sdt = document.getElementById("sdt").value.trim();
    var ngay = document.getElementById("ngayDen").value;   // dạng yyyy-mm-dd
    var loi = document.getElementById("loi");

    var d = new Date();
    var homNay = d.getFullYear() + "-" +
        String(d.getMonth() + 1).padStart(2, "0") + "-" +
        String(d.getDate()).padStart(2, "0");

    if (hoTen == "" || sdt == "" || ngay == "") {
        loi.innerHTML = "Vui lòng nhập đầy đủ thông tin";
        return false;
    }
    if (!/^0[0-9]{9}$/.test(sdt)) {
        loi.innerHTML = "Số điện thoại phải đủ 10 số, bắt đầu bằng 0";
        return false;
    }
    if (ngay < homNay) {
        loi.innerHTML = "Ngày đến không được ở quá khứ";
        return false;
    }
    return true;
}

// Câu 10: sáng / tối
function doiCheDo() {
    document.body.classList.toggle("toi");
}
