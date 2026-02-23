// ===== LOGIN =====
function login() {
  const name = document.getElementById("name").value;
  const classRoom = document.getElementById("class").value;

  if (name === "" || classRoom === "") {
    alert("กรุณากรอกชื่อและห้อง");
    return;
  }

  localStorage.setItem("studentName", name);
  localStorage.setItem("studentClass", classRoom);

  window.location.href = "index.php";
}

// ===== LOGOUT =====
function logout() {
  localStorage.clear(); // ลบทุกอย่างทีเดียว

  alert("ออกจากระบบเรียบร้อย");
  window.location.href = "login.php";
}


// แสดงชื่อผู้ใช้งาน
document.addEventListener("DOMContentLoaded", function () {
  const studentName = localStorage.getItem("studentName");
  const display = document.getElementById("studentDisplay");

  if (studentName && display) {
    display.innerText = "ชื่อผู้ใช้งาน: " + studentName;
  }
});

