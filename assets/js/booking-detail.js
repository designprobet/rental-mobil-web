// booking-detail.js - Receipt page dengan fungsi Download PDF yang berfungsi

window.addEventListener("load", function () {
  console.log("✅ booking-detail.js loaded");

  const stored = localStorage.getItem("bookingData");
  console.log("📦 stored:", stored);

  if (!stored) {
    console.warn("⚠️ bookingData kosong");
    Swal.fire({
      icon: "warning",
      title: "Data Tidak Ditemukan",
      text: "Tidak ada data booking. Silakan lakukan pemesanan terlebih dahulu.",
      confirmButtonText: "Kembali ke Home",
    }).then(() => {
      window.location.href = "index.php";
    });
    return;
  }

  let booking = {};
  try {
    booking = JSON.parse(stored);
    console.log("✅ Parsed:", booking);
  } catch (e) {
    console.error("❌ Error parse:", e);
    return;
  }

  // ===== ISI SETIAP FIELD =====
  const renterName = document.getElementById("renterName");
  if (renterName) renterName.textContent = booking.fullName || "-";

  const renterContact = document.getElementById("renterContact");
  if (renterContact)
    renterContact.textContent =
      (booking.email || "-") + " • " + (booking.phone || "-");

  const pickupDate = document.getElementById("pickupDate");
  if (pickupDate) {
    const d = new Date(booking.pickup);
    pickupDate.textContent = d.toLocaleString("id-ID", {
      day: "2-digit",
      month: "short",
      year: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  }

  const returnDate = document.getElementById("returnDate");
  if (returnDate) {
    const d = new Date(booking.return);
    returnDate.textContent = d.toLocaleString("id-ID", {
      day: "2-digit",
      month: "short",
      year: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  }

  const rentalDuration = document.getElementById("rentalDuration");
  if (rentalDuration) rentalDuration.textContent = booking.duration || "-";

  const pickupOption = document.getElementById("pickupOption");
  if (pickupOption) {
    let opt = booking.pickupOption || "-";
    if (opt === "office") opt = "Ambil di Kantor";
    if (opt === "deliver") opt = "Diantarkan";
    pickupOption.textContent = opt;
  }

  const serviceType = document.getElementById("serviceType");
  if (serviceType) {
    let svc = booking.service || "-";
    if (svc === "basic") svc = "Tanpa Sopir";
    if (svc === "driver") svc = "Dengan Sopir";
    serviceType.textContent = svc;
  }

  const rentalType = document.getElementById("rentalType");
  if (rentalType) {
    let type = booking.rentalType || "-";
    if (type === "shortterm") type = "Short Term";
    if (type === "longterm") type = "Long Term";
    if (type === "charter") type = "Charter";
    if (type === "chauffeur") type = "Chauffeur";
    if (type === "corporate") type = "Corporate";
    rentalType.textContent = type;
  }

  const totalSewa = document.getElementById("totalSewa");
  const depositAmount = document.getElementById("depositAmount");
  const totalPrice = document.getElementById("totalPrice");

  if (totalSewa) {
    let amount = booking.totalBeforeDeposit || 0;
    totalSewa.textContent =
      amount > 0 ? "Rp " + amount.toLocaleString("id-ID") : "Rp -";
  }

  if (depositAmount) {
    let amount = booking.deposit || 0;
    depositAmount.textContent =
      amount > 0 ? "Rp " + amount.toLocaleString("id-ID") : "Rp -";
  }

  if (totalPrice) {
    let total = booking.total || 0;
    totalPrice.textContent =
      total > 0 ? "Rp " + total.toLocaleString("id-ID") : "Rp -";
  }

  // ===== DRAW INVOICE ON CANVAS =====
  const canvas = document.getElementById("invoiceCanvas");
  const ctx = canvas.getContext("2d");

  function drawInvoicePreview() {
    const width = canvas.width;
    const height = canvas.height;

    // Background
    ctx.fillStyle = "#ffffff";
    ctx.fillRect(0, 0, width, height);

    // Header
    ctx.fillStyle = "#360303";
    ctx.fillRect(0, 0, width, 80);

    // Logo/Title
    ctx.fillStyle = "#ffffff";
    ctx.font = "bold 28px Poppins, sans-serif";
    ctx.fillText("SOVEREIGN", 20, 45);
    ctx.font = "14px Poppins, sans-serif";
    ctx.fillText("Invoice Penyewaan Mobil", 20, 65);

    // Booking ID
    ctx.fillStyle = "#333333";
    ctx.font = "bold 16px Poppins, sans-serif";
    ctx.fillText("ID Booking: " + (booking.bookingId || "-"), 20, 110);

    // Customer Info
    ctx.font = "14px Poppins, sans-serif";
    ctx.fillText("Nama: " + (booking.fullName || "-"), 20, 140);
    ctx.fillText("Email: " + (booking.email || "-"), 20, 165);
    ctx.fillText("No HP: " + (booking.phone || "-"), 20, 190);

    // Divider
    ctx.strokeStyle = "#ddd";
    ctx.lineWidth = 1;
    ctx.beginPath();
    ctx.moveTo(20, 210);
    ctx.lineTo(width - 20, 210);
    ctx.stroke();

    // Rental Details
    ctx.font = "bold 14px Poppins, sans-serif";
    ctx.fillText("Detail Penyewaan:", 20, 235);

    ctx.font = "13px Poppins, sans-serif";
    const pickupText = booking.pickup
      ? new Date(booking.pickup).toLocaleString("id-ID", {
          day: "2-digit",
          month: "short",
          hour: "2-digit",
          minute: "2-digit",
        })
      : "-";
    const returnText = booking.return
      ? new Date(booking.return).toLocaleString("id-ID", {
          day: "2-digit",
          month: "short",
          hour: "2-digit",
          minute: "2-digit",
        })
      : "-";

    ctx.fillText("Pick-up: " + pickupText, 20, 260);
    ctx.fillText("Return: " + returnText, 20, 285);
    ctx.fillText("Durasi: " + (booking.duration || "-"), 20, 310);

    // Divider
    ctx.beginPath();
    ctx.moveTo(20, 330);
    ctx.lineTo(width - 20, 330);
    ctx.stroke();

    // Price Details
    ctx.font = "bold 14px Poppins, sans-serif";
    ctx.fillText("Rincian Biaya:", 20, 355);

    ctx.font = "13px Poppins, sans-serif";
    const totalSewaText = booking.totalBeforeDeposit
      ? "Rp " + booking.totalBeforeDeposit.toLocaleString("id-ID")
      : "Rp 0";
    const depositText = booking.deposit
      ? "Rp " + booking.deposit.toLocaleString("id-ID")
      : "Rp 0";
    const totalText = booking.total
      ? "Rp " + booking.total.toLocaleString("id-ID")
      : "Rp 0";

    ctx.fillText("Total Sewa: " + totalSewaText, 20, 380);
    ctx.fillText("Deposit: " + depositText, 20, 405);

    // Divider
    ctx.beginPath();
    ctx.moveTo(20, 420);
    ctx.lineTo(width - 20, 420);
    ctx.stroke();

    // Total
    ctx.fillStyle = "#360303";
    ctx.font = "bold 18px Poppins, sans-serif";
    ctx.fillText("TOTAL:", 20, 450);
    ctx.fillText(totalText, 20, 475);

    // Footer
    ctx.fillStyle = "#666666";
    ctx.font = "11px Poppins, sans-serif";
    ctx.fillText(
      "Terima kasih telah mempercayai Sovereign Car Rental",
      20,
      540
    );
    ctx.fillText(
      "CitraLand CBD Boulevard, Surabaya | +62 812-3456-7890",
      20,
      560
    );
  }

  drawInvoicePreview();

  // ===== DOWNLOAD PDF BUTTON =====
  const downloadPdfBtn = document.getElementById("downloadPdf");
  if (downloadPdfBtn) {
    downloadPdfBtn.addEventListener("click", function () {
      // Load jsPDF from CDN
      if (typeof jspdf === "undefined") {
        const script = document.createElement("script");
        script.src =
          "https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js";
        script.onload = function () {
          generatePDF();
        };
        document.head.appendChild(script);
      } else {
        generatePDF();
      }
    });
  }

  function generatePDF() {
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    // Header
    doc.setFillColor(54, 3, 3);
    doc.rect(0, 0, 210, 30, "F");

    doc.setTextColor(255, 255, 255);
    doc.setFontSize(24);
    doc.setFont("helvetica", "bold");
    doc.text("SOVEREIGN", 15, 15);

    doc.setFontSize(12);
    doc.setFont("helvetica", "normal");
    doc.text("Invoice Penyewaan Mobil", 15, 23);

    // Reset color
    doc.setTextColor(0, 0, 0);

    // Booking ID
    doc.setFontSize(14);
    doc.setFont("helvetica", "bold");
    doc.text("ID Booking: " + (booking.bookingId || "-"), 15, 45);

    // Customer Info
    doc.setFontSize(11);
    doc.setFont("helvetica", "normal");
    doc.text("Nama: " + (booking.fullName || "-"), 15, 60);
    doc.text("Email: " + (booking.email || "-"), 15, 68);
    doc.text("No HP: " + (booking.phone || "-"), 15, 76);

    // Line
    doc.setDrawColor(200, 200, 200);
    doc.line(15, 82, 195, 82);

    // Rental Details
    doc.setFont("helvetica", "bold");
    doc.text("Detail Penyewaan:", 15, 92);

    doc.setFont("helvetica", "normal");
    const pickupText = booking.pickup
      ? new Date(booking.pickup).toLocaleString("id-ID", {
          day: "2-digit",
          month: "short",
          year: "numeric",
          hour: "2-digit",
          minute: "2-digit",
        })
      : "-";
    const returnText = booking.return
      ? new Date(booking.return).toLocaleString("id-ID", {
          day: "2-digit",
          month: "short",
          year: "numeric",
          hour: "2-digit",
          minute: "2-digit",
        })
      : "-";

    doc.text("Pick-up: " + pickupText, 15, 102);
    doc.text("Return: " + returnText, 15, 110);
    doc.text("Durasi: " + (booking.duration || "-"), 15, 118);

    let pickupOpt = booking.pickupOption || "-";
    if (pickupOpt === "office") pickupOpt = "Ambil di Kantor";
    if (pickupOpt === "deliver") pickupOpt = "Diantarkan";
    doc.text("Lokasi Pengambilan: " + pickupOpt, 15, 126);

    let svc = booking.service || "-";
    if (svc === "basic") svc = "Tanpa Sopir";
    if (svc === "driver") svc = "Dengan Sopir";
    doc.text("Layanan: " + svc, 15, 134);

    let type = booking.rentalType || "-";
    if (type === "shortterm") type = "Short Term";
    if (type === "longterm") type = "Long Term";
    if (type === "charter") type = "Charter";
    if (type === "chauffeur") type = "Chauffeur";
    if (type === "corporate") type = "Corporate";
    doc.text("Tipe Sewa: " + type, 15, 142);

    // Line
    doc.line(15, 148, 195, 148);

    // Price Details
    doc.setFont("helvetica", "bold");
    doc.text("Rincian Biaya:", 15, 158);

    doc.setFont("helvetica", "normal");
    const totalSewaText = booking.totalBeforeDeposit
      ? "Rp " + booking.totalBeforeDeposit.toLocaleString("id-ID")
      : "Rp 0";
    const depositText = booking.deposit
      ? "Rp " + booking.deposit.toLocaleString("id-ID")
      : "Rp 0";
    const totalText = booking.total
      ? "Rp " + booking.total.toLocaleString("id-ID")
      : "Rp 0";

    doc.text("Total Sewa:", 15, 168);
    doc.text(totalSewaText, 120, 168);

    doc.text("Deposit:", 15, 176);
    doc.text(depositText, 120, 176);

    // Line
    doc.setLineWidth(0.5);
    doc.line(15, 182, 195, 182);

    // Total
    doc.setFontSize(14);
    doc.setFont("helvetica", "bold");
    doc.setTextColor(54, 3, 3);
    doc.text("TOTAL:", 15, 192);
    doc.text(totalText, 120, 192);

    // Reset color
    doc.setTextColor(0, 0, 0);

    // Special Request
    if (booking.specialRequest && booking.specialRequest !== "-") {
      doc.setFontSize(11);
      doc.setFont("helvetica", "bold");
      doc.text("Request Khusus:", 15, 210);
      doc.setFont("helvetica", "normal");
      const splitRequest = doc.splitTextToSize(booking.specialRequest, 180);
      doc.text(splitRequest, 15, 218);
    }

    // Footer
    doc.setFontSize(9);
    doc.setTextColor(100, 100, 100);
    doc.text("Terima kasih telah mempercayai Sovereign Car Rental", 15, 270);
    doc.text(
      "CitraLand CBD Boulevard, Made, Kec. Sambikerep, Surabaya, Jawa Timur 60219",
      15,
      276
    );
    doc.text("+62 812-3456-7890 | support@sovereign.com", 15, 282);

    // Save PDF
    const filename = "Invoice_" + (booking.bookingId || "Booking") + ".pdf";
    doc.save(filename);

    Swal.fire({
      icon: "success",
      title: "PDF Downloaded!",
      text: "Invoice berhasil diunduh sebagai " + filename,
      timer: 2000,
      showConfirmButton: false,
    });
  }

  // ===== SEND EMAIL BUTTON =====
  const sendEmailBtn = document.getElementById("sendEmail");
  if (sendEmailBtn) {
    sendEmailBtn.addEventListener("click", function () {
      Swal.fire({
        title: "Kirim Invoice ke Email",
        html: `Invoice akan dikirim ke:<br><strong>${
          booking.email || "user@example.com"
        }</strong>`,
        icon: "question",
        showCancelButton: true,
        confirmButtonText: "Kirim",
        cancelButtonText: "Batal",
        confirmButtonColor: "#360303",
      }).then((result) => {
        if (result.isConfirmed) {
          // TODO: Integrate with backend email API
          Swal.fire({
            icon: "success",
            title: "Email Terkirim!",
            text: "Invoice telah dikirim ke " + (booking.email || "email Anda"),
            timer: 2000,
            showConfirmButton: false,
          });
        }
      });
    });
  }

  console.log("✅ Semua field dan fungsi selesai");
});
