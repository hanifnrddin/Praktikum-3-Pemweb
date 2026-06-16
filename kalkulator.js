// Muhammad Hanif Nuruddin Jabbar | 202432042
window.onload = function() {
    const welcomeMsg = document.getElementById('welcome-message');
    welcomeMsg.textContent = "✓ Halaman siap. Masukkan nilai untuk memulai perhitungan.";
};

function hitungNilaiAkhir(tugas, uts, uas) {
    return (tugas * 0.30) + (uts * 0.30) + (uas * 0.40);
}

function tentukanGrade(nilai) {
    if (nilai >= 80) return 'A';
    if (nilai >= 70) return 'B';
    if (nilai >= 60) return 'C';
    if (nilai >= 50) return 'D';
    return 'E';
}

function validasiInput(nilai, nama) {
    if (nilai === '') {
        return `Nilai ${nama} tidak boleh kosong.`;
    }
    const angka = parseFloat(nilai);
    if (isNaN(angka)) {
        return `Nilai ${nama} harus berupa angka.`;
    }
    if (angka < 0 || angka > 100) {
        return `Nilai ${nama} harus berada di antara 0 - 100.`;
    }
    return null; 
}

const btnHitung = document.getElementById('btn-hitung');

btnHitung.addEventListener('click', function() {
    const inputTugas = document.getElementById('nilaiTugas').value;
    const inputUts = document.getElementById('nilaiUts').value;
    const inputUas = document.getElementById('nilaiUas').value;

    console.log("=== Log Debugging ===");
    console.log("Input Mentah - Tugas:", inputTugas, "| UTS:", inputUts, "| UAS:", inputUas);

    const errorDiv = document.getElementById('error-message');
    const hasilDiv = document.getElementById('hasil-container');

    const errorTugas = validasiInput(inputTugas, "Tugas");
    const errorUts = validasiInput(inputUts, "UTS");
    const errorUas = validasiInput(inputUas, "UAS");

    if (errorTugas || errorUts || errorUas) {
        errorDiv.textContent = errorTugas || errorUts || errorUas;
        errorDiv.classList.remove('hidden');
        hasilDiv.classList.add('hidden');
        return; 
    }

    errorDiv.classList.add('hidden');

    const tugas = parseFloat(inputTugas);
    const uts = parseFloat(inputUts);
    const uas = parseFloat(inputUas);

    const nilaiAkhir = hitungNilaiAkhir(tugas, uts, uas);
    const grade = tentukanGrade(nilaiAkhir);

    console.log("Nilai Akhir:", nilaiAkhir.toFixed(2));
    console.log("Grade:", grade);

    document.getElementById('angka-akhir').textContent = nilaiAkhir.toFixed(2);
    
    const gradeBox = document.getElementById('grade-akhir');
    gradeBox.textContent = `Grade ${grade}`;

    gradeBox.className = 'grade-box'; 
    gradeBox.classList.add(`grade-${grade}`);

    hasilDiv.classList.remove('hidden');
});