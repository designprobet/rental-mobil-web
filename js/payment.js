// payment.js - Sovereign Car Rental (Diperbaiki dengan validasi upload)

// === DOM REFS ===
const orderForm = document.getElementById("orderForm");

// Input Elements
const nameEl = document.getElementById("name");
const emailEl = document.getElementById("email");
const phoneEl = document.getElementById("phone");
const pickupEl = document.getElementById("pickup");
const returnEl = document.getElementById("return");
const pickupOptionEl = document.getElementById("pickupOption");
const serviceEl = document.getElementById("service");
const rentalTypeEl = document.getElementById("rentalType");
const ktpEl = document.getElementById("ktp");
const simEl = document.getElementById("sim");
const specialRequestEl = document.getElementById("specialRequest");

// Preview Elements
const ktpPreview = document.getElementById("ktpPreview");
const simPreview = document.getElementById("simPreview");

// Summary Elements
const sumName = document.getElementById("sumName");
const sumPhone = document.getElementById("sumPhone");
const sumPickup = document.getElementById("sumPickup");
const sumReturn = document.getElementById("sumReturn");
const sumDuration = document.getElementById("sumDuration");
const sumPickupOpt = document.getElementById("sumPickupOpt");
const sumService = document.getElementById("sumService");
const sumType = document.getElementById("sumType");
const sumRequest = document.getElementById("sumRequest");
const costBreak = document.getElementById("costBreak");
const sumTotal = document.getElementById("sumTotal");

// Buttons
const previewBtn = document.getElementById("previewBtn");
const submitBtn = document.getElementById("submitBtn");
const resetBtn = document.getElementById("resetBtn");

let confirmed = false;
let ktpFile = null;
let simFile = null;

function setFormDisabled(disabled) {
  [
    nameEl,
    emailEl,
    phoneEl,
    pickupEl,
    returnEl,
    pickupOptionEl,
    serviceEl,
    rentalTypeEl,
    ktpEl,
    simEl,
    specialRequestEl,
  ].forEach((el) => {
    if (el) el.disabled = disabled;
  });
  submitBtn.disabled = disabled;
}

// Konstanta Harga
const BASE_PRICE_PER_DAY = 5700000;
const DRIVER_FEE = 350000;
const OVERTIME_FEE = 500000;
const DELIVERY_FEE = 50000;
const DEPOSIT = 500000;

// === HELPER ===
const formatRupiah = (n) => "Rp " + Math.round(n).toLocaleString("id-ID");

function calcDuration(startISO, endISO) {
  const s = new Date(startISO);
  const e = new Date(endISO);
  if (isNaN(s) || isNaN(e) || e <= s) return null;
  const diffMs = e - s;
  const totalMinutes = Math.floor(diffMs / 60000);
  const hours = Math.floor(totalMinutes / 60);
  const minutes = totalMinutes % 60;
  return { hours, minutes, totalMinutes };
}

function formatDateTime(iso) {
  const d = new Date(iso);
  const opt = {
    day: "2-digit",
    month: "short",
    hour: "2-digit",
    minute: "2-digit",
  };
  return d.toLocaleString("id-ID", opt);
}

// === FILE UPLOAD HANDLER ===
ktpEl.addEventListener("change", (e) => {
  const file = e.target.files[0];
  if (file) {
    ktpFile = file;
    ktpPreview.textContent = `✓ ${file.name}`;
    ktpPreview.style.color = "#28a745";
  } else {
    ktpFile = null;
    ktpPreview.textContent = "Belum ada file";
    ktpPreview.style.color = "#666";
  }
});

simEl.addEventListener("change", (e) => {
  const file = e.target.files[0];
  if (file) {
    simFile = file;
    simPreview.textContent = `✓ ${file.name}`;
    simPreview.style.color = "#28a745";
  } else {
    simFile = null;
    simPreview.textContent = "Belum ada file";
    simPreview.style.color = "#666";
  }
});

// === UPDATE SUMMARY ===
function updateSummary() {
  sumName.textContent = nameEl.value || "-";
  sumPhone.textContent = phoneEl.value || "-";
  sumPickupOpt.textContent =
    pickupOptionEl.options[pickupOptionEl.selectedIndex].text;
  sumService.textContent = serviceEl.options[serviceEl.selectedIndex].text;

  if (!pickupEl.value || !returnEl.value) {
    sumDuration.textContent = "-";
    sumTotal.textContent = "Rp 0";
    sumPickup.textContent = "-";
    sumReturn.textContent = "-";
    return;
  }

  sumPickup.textContent = formatDateTime(pickupEl.value);
  sumReturn.textContent = formatDateTime(returnEl.value);

  const dur = calcDuration(pickupEl.value, returnEl.value);
  if (!dur) {
    sumDuration.textContent = "Tanggal tidak valid";
    return;
  }

  const fullDays = Math.floor(dur.hours / 24);
  const extraHours = dur.hours % 24;

  let totalPrice = 0;
  let lines = [];

  if (fullDays > 0) {
    const base = fullDays * BASE_PRICE_PER_DAY;
    totalPrice += base;
    lines.push({ label: `Sewa ${fullDays} hari`, value: formatRupiah(base) });
  }

  if (extraHours > 0 || dur.minutes > 0) {
    const overtimeCount = Math.ceil(extraHours + dur.minutes / 60);
    const overtime = overtimeCount * OVERTIME_FEE;
    totalPrice += overtime;
    lines.push({
      label: `Overtime ${overtimeCount} jam`,
      value: formatRupiah(overtime),
    });
  }

  if (serviceEl.value === "driver") {
    totalPrice += DRIVER_FEE;
    lines.push({ label: "Biaya Sopir", value: formatRupiah(DRIVER_FEE) });
  }

  if (pickupOptionEl.value === "deliver") {
    totalPrice += DELIVERY_FEE;
    lines.push({ label: "Biaya Antar", value: formatRupiah(DELIVERY_FEE) });
  }

  let discount = 0;
  if (rentalTypeEl.value === "corporate") {
    discount = totalPrice * 0.05;
    totalPrice -= discount;
    lines.push({
      label: "Diskon Corporate (5%)",
      value: "-" + formatRupiah(discount),
    });
  } else if (rentalTypeEl.value === "longterm") {
    discount = totalPrice * 0.1;
    totalPrice -= discount;
    lines.push({
      label: "Diskon Long Term (10%)",
      value: "-" + formatRupiah(discount),
    });
  }

  totalPrice += DEPOSIT;
  lines.push({ label: "Deposit (wajib)", value: formatRupiah(DEPOSIT) });

  sumDuration.textContent = `${dur.hours} jam${
    dur.minutes > 0 ? " " + dur.minutes + " menit" : ""
  }`;
  sumType.textContent = rentalTypeEl.options[rentalTypeEl.selectedIndex].text;
  sumRequest.textContent = specialRequestEl.value.trim() || "-";

  costBreak.innerHTML = lines
    .map(
      (l) =>
        `<div class="line"><span>${l.label}</span><strong>${l.value}</strong></div>`
    )
    .join("");

  sumTotal.textContent = formatRupiah(totalPrice);
  return totalPrice;
}

// === STEPPER ===
const step1 = document.getElementById("step1");
const step2 = document.getElementById("step2");
const step3 = document.getElementById("step3");

function setStep(stage) {
  [step1, step2, step3].forEach((s) =>
    s.classList.remove("active", "completed")
  );
  if (stage === 1) step1.classList.add("active");
  else if (stage === 2) {
    step1.classList.add("completed");
    step2.classList.add("active");
  } else if (stage === 3) {
    step1.classList.add("completed");
    step2.classList.add("completed");
    step3.classList.add("active");
  }
}
setStep(1);

// === BUTTON AKSI ===
previewBtn.addEventListener("click", () => {
  if (confirmed) {
    setFormDisabled(false);
    confirmed = false;
    previewBtn.textContent = "Perbarui Ringkasan";
    return;
  }
  updateSummary();
});

resetBtn.addEventListener("click", () => {
  orderForm.reset();
  ktpFile = null;
  simFile = null;
  ktpPreview.textContent = "Belum ada file";
  simPreview.textContent = "Belum ada file";
  ktpPreview.style.color = "#666";
  simPreview.style.color = "#666";
  costBreak.innerHTML = "";
  sumTotal.textContent = "Rp 0";
});

// === SUBMIT (VALIDASI LENGKAP) ===
submitBtn.addEventListener("click", () => {
  // Validasi semua field wajib
  if (
    !nameEl.value ||
    !emailEl.value ||
    !phoneEl.value ||
    !pickupEl.value ||
    !returnEl.value
  ) {
    Swal.fire({
      icon: "warning",
      title: "Lengkapi Data",
      text: "Isi semua data utama (Nama, Email, No HP, Pick-up, Return) sebelum melanjutkan.",
    });
    return;
  }

  // Validasi upload KTP dan SIM
  if (!ktpFile || !simFile) {
    Swal.fire({
      icon: "error",
      title: "Upload Dokumen",
      text: "Harap upload foto KTP dan SIM terlebih dahulu sebelum melanjutkan ke pembayaran.",
    });
    return;
  }

  const total = updateSummary();
  const paySection = document.querySelector(".panel-right");
  let resultBox = document.getElementById("paymentResult");
  if (resultBox) resultBox.remove();

  // Scroll ke panel kanan
  paySection.scrollIntoView({ behavior: "smooth", block: "start" });

  resultBox = document.createElement("div");
  resultBox.id = "paymentResult";
  resultBox.className = "payment-result";
  resultBox.innerHTML = `
    <div class="divider"></div>
    <h4 class="result-title">Konfirmasi Pembayaran</h4>
    <div class="pay-select">
      <select id="payMethodSelect">
        <option value="" disabled selected>Pilih metode</option>
        <option value="bank">Transfer Bank</option>
        <option value="office">Tunai di Kantor</option>
      </select>
      <select id="payTypeSelect">
        <option value="" disabled selected>Pilih jenis pembayaran</option>
        <option value="deposit">Bayar Deposit Saja</option>
        <option value="full">Lunasi Sekarang</option>
      </select>
    </div>
    <div id="bankChoiceBox" style="display:none; margin-top:8px;">
      <select id="bankSelect">
        <option value="" disabled selected>Pilih Bank</option>
        <option value="bca">BCA - 1234567890</option>
        <option value="mandiri">Mandiri - 9876543210</option>
        <option value="bri">BRI - 1122334455</option>
      </select>
    </div>
    <button id="confirmPayBtn" class="btn primary confirm-pay-btn">Lanjutkan Pembayaran</button>
    <div id="payInstruction" class="pay-instruction"></div>
  `;
  const note = paySection.querySelector(".pay-note");
  note.insertAdjacentElement("afterend", resultBox);

  const payMethodSel = resultBox.querySelector("#payMethodSelect");
  const payTypeSel = resultBox.querySelector("#payTypeSelect");
  const bankChoiceBox = resultBox.querySelector("#bankChoiceBox");
  const bankSel = resultBox.querySelector("#bankSelect");
  const confirmBtn = resultBox.querySelector("#confirmPayBtn");
  const instruction = resultBox.querySelector("#payInstruction");

  payMethodSel.addEventListener("change", () => {
    bankChoiceBox.style.display =
      payMethodSel.value === "bank" ? "block" : "none";
  });

  confirmBtn.addEventListener("click", () => {
    const payMethod = payMethodSel.value;
    const payType = payTypeSel.value;
    const bank = bankSel.value;

    if (!payMethod || !payType) {
      instruction.innerHTML = `<p style="color:#b00;">Pilih metode dan jenis pembayaran terlebih dahulu.</p>`;
      return;
    }
    if (payMethod === "bank" && !bank) {
      instruction.innerHTML = `<p style="color:#b00;">Pilih bank tujuan terlebih dahulu.</p>`;
      return;
    }

    let html = "";
    let bankInfo = "";
    if (bank === "bca") bankInfo = "BCA 1234567890 a.n. PT Sovereign Auto";
    else if (bank === "mandiri")
      bankInfo = "Mandiri 9876543210 a.n. PT Sovereign Auto";
    else if (bank === "bri") bankInfo = "BRI 1122334455 a.n. PT Sovereign Auto";

    if (payMethod === "office") {
      html = `
        <div class="info-box">
          <strong>Tunai di Kantor</strong><br>
          Deposit <b>Rp 500.000</b> wajib ditransfer terlebih dahulu ke:<br>
          <strong>${bankInfo || "Pilih bank di atas"}</strong>
        </div>`;
    } else {
      const payText =
        payType === "deposit"
          ? `Transfer deposit sebesar <b>${formatRupiah(DEPOSIT)}</b> ke:`
          : `Transfer total biaya <b>${formatRupiah(total)}</b> ke:`;
      html = `
        <div class="info-box">
          ${payText}<br><br>
          <strong>${bankInfo}</strong><br><br>
          Setelah transfer, konfirmasi via WhatsApp <b>+62 812-3456-7890</b>
        </div>`;
    }

    instruction.innerHTML = html;
    setStep(2);

    const doneBtn = document.createElement("button");
    doneBtn.textContent = "Konfirmasi Pembayaran";
    doneBtn.className = "btn primary confirm-final-btn";
    doneBtn.style.marginTop = "12px";
    instruction.appendChild(doneBtn);

    doneBtn.addEventListener("click", () => {
      const totalWithDeposit = sumTotal.textContent;
      const totalNumeric = parseInt(totalWithDeposit.replace(/\D/g, "")) || 0;
      const totalBeforeDeposit = totalNumeric - DEPOSIT;

      const bookingData = {
        bookingId: "SV" + Date.now(),
        fullName: nameEl.value,
        email: emailEl.value,
        phone: phoneEl.value,
        pickup: pickupEl.value,
        return: returnEl.value,
        pickupOption: pickupOptionEl.value,
        service: serviceEl.value,
        rentalType: rentalTypeEl.value,
        duration: sumDuration.textContent,
        totalBeforeDeposit: totalBeforeDeposit,
        deposit: DEPOSIT,
        total: totalNumeric,
        totalFormatted: totalWithDeposit,
        specialRequest: specialRequestEl.value || "-",
        paymentMethod: payMethod,
        paymentType: payType,
        bank: bank || "-",
      };

      localStorage.setItem("bookingData", JSON.stringify(bookingData));
      setFormDisabled(true);
      confirmed = true;

      Swal.fire({
        icon: "success",
        title: "Pembayaran Diterima!",
        text: "Data telah dikonfirmasi.",
        timer: 1500,
        showConfirmButton: false,
      }).then(() => {
        setStep(3);
        instruction.innerHTML = `
          <div class="info-box">
            ✅ Pembayaran diterima.<br>
            Silakan lanjut ke halaman <b>Detail Booking</b> untuk melihat invoice dan detail penyewaan Anda.
          </div>
          <button id="myBookingBtn" class="btn primary detail-booking-btn">Lihat Detail Booking</button>
        `;
        const btn = document.getElementById("myBookingBtn");
        if (btn)
          btn.addEventListener("click", () => {
            window.location.href = "booking-detail.php";
          });
      });
    });
  });
});

// === AUTO UPDATE ===
[
  nameEl,
  phoneEl,
  pickupEl,
  returnEl,
  pickupOptionEl,
  serviceEl,
  rentalTypeEl,
  specialRequestEl,
].forEach((el) => {
  if (el) {
    el.addEventListener("change", updateSummary);
    el.addEventListener("input", updateSummary);
  }
});

updateSummary();
