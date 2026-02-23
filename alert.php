<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}
if (!isset($_SESSION['alert'])) return;

$alert = $_SESSION['alert'];
unset($_SESSION['alert']);
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
Swal.fire({
  icon: "<?= $alert['type'] ?>", 
  title: "<?= $alert['title'] ?>",
  text: "<?= $alert['message'] ?>",
  confirmButtonColor: "#1e88e5"
});
</script>
