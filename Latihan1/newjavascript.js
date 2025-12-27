/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Other/javascript.js to edit this template
 */
import java.io.FileWriter;
import java.io.IOException;
import java.util.Scanner;

public class KuisPembayaranKos {
    // Pertanyaan dan ringkasan jawaban (sesuai hasil kuesioner)
    private static final String[] QUESTIONS = {
        "1. Apa hal pertama yang Anda perhatikan saat menggunakan sistem pembayaran online?",
        "2. Apa yang membuat Anda tertarik menggunakan sistem pembayaran kos berbasis online?",
        "3. Apa jenis informasi yang penting ditampilkan dalam sistem pembayaran kos?",
        "4. Siapa yang seharusnya bisa mengelola data pembayaran kos di sistem?",
        "5. Di mana Anda paling sering mengakses layanan berbasis online?",
        "6. Di mana Anda lebih nyaman melakukan transaksi pembayaran kos?",
        "7. Kapan Anda merasa perlu adanya sistem pembayaran kos berbasis online?",
        "8. Kapan waktu yang paling sering Anda melakukan pembayaran kos?",
        "9. Mengapa sistem pembayaran kos via online lebih baik dibanding manual?",
        "10. Mengapa penting ada bukti pembayaran digital?",
        "11. Bagaimana Anda menilai keamanan sistem pembayaran online?",
        "12. Bagaimana sistem sebaiknya menampilkan status pembayaran?",
        "13. Bagaimana tingkat kepuasan Anda terhadap ide sistem pembayaran kos online?",
        "14. Metode pembayaran apa yang cocok untuk pembayaran kos via online?"
    };

    private static final String[] SUMMARIES = {
        "Mayoritas memperhatikan kecepatan transaksi dan keamanan sistem.",
        "Karena bisa diakses kapan saja, tidak perlu bertemu langsung, dan lebih efisien.",
        "Jumlah tagihan, tanggal jatuh tempo, status, dan riwayat pembayaran.",
        "Pemilik kos, admin, dan penyewa (akses berdasarkan peran).",
        "Mayoritas mengakses melalui smartphone.",
        "Umumnya memilih aplikasi khusus atau website resmi.",
        "Saat tinggal jauh dari pemilik kos atau sering lupa jadwal pembayaran.",
        "Tidak menentu; cenderung pagi atau siang hari.",
        "Lebih cepat, efisien, dan data tersimpan otomatis.",
        "Sebagai bukti sah transaksi dan untuk menghindari kesalahpahaman.",
        "Sebagian besar menilai cukup aman hingga sangat aman.",
        "Dengan indikator warna (hijau = lunas) atau teks status (Lunas/Belum Bayar).",
        "Sebagian besar cukup puas hingga sangat puas.",
        "Transfer rekening, QRIS, dan Virtual Account (VA) adalah metode populer."
    };

    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        while (true) {
            printMenu();
            System.out.print("Pilih opsi (1-4): ");
            String choice = sc.nextLine().trim();
            switch (choice) {
                case "1":
                    displayAllSummary();
                    break;
                case "2":
                    displaySingleDetail(sc);
                    break;
                case "3":
                    System.out.print("Masukkan nama file CSV (mis. hasil_kuesioner.csv): ");
                    String filename = sc.nextLine().trim();
                    if (filename.isEmpty()) filename = "hasil_kuesioner.csv";
                    try {
                        exportToCSV(filename);
                        System.out.println("Berhasil export ke file: " + filename);
                    } catch (IOException e) {
                        System.out.println("Gagal export: " + e.getMessage());
                    }
                    break;
                case "4":
                    System.out.println("Keluar. Sukses ya pengerjaannya, bre!");
                    sc.close();
                    return;
                default:
                    System.out.println("Opsi tidak dikenal. Coba lagi.");
            }
            System.out.println(); // spasi antar aksi
        }
    }

    private static void printMenu() {
        System.out.println("=== APLIKASI RINGKAS HASIL KUESIONER: Pembayaran Kos Online ===");
        System.out.println("1) Tampilkan ringkasan semua pertanyaan");
        System.out.println("2) Tampilkan detail pertanyaan tertentu");
        System.out.println("3) Export ringkasan ke file CSV");
        System.out.println("4) Keluar");
    }

    private static void displayAllSummary() {
        System.out.println("\n--- Ringkasan 14 Pertanyaan dan Jawaban ---");
        for (int i = 0; i < QUESTIONS.length; i++) {
            System.out.printf("%s\n   Ringkasan: %s\n\n", QUESTIONS[i], SUMMARIES[i]);
        }
    }

    private static void displaySingleDetail(Scanner sc) {
        System.out.print("Masukkan nomor pertanyaan (1-14): ");
        String s = sc.nextLine().trim();
        try {
            int idx = Integer.parseInt(s);
            if (idx < 1 || idx > QUESTIONS.length) {
                System.out.println("Nomor harus antara 1 hingga " + QUESTIONS.length);
                return;
            }
            int i = idx - 1;
            System.out.println("\n" + QUESTIONS[i]);
            System.out.println("Ringkasan Jawaban: " + SUMMARIES[i]);
        } catch (NumberFormatException e) {
            System.out.println("Input tidak valid. Masukkan angka.");
        }
    }

    private static void exportToCSV(String filename) throws IOException {
        // Format CSV sederhana: "No","Pertanyaan","Ringkasan Jawaban"
        try (FileWriter fw = new FileWriter(filename)) {
            fw.append("\"No\",\"Pertanyaan\",\"Ringkasan Jawaban\"\n");
            for (int i = 0; i < QUESTIONS.length; i++) {
                String q = QUESTIONS[i].replace("\"", "\"\""); // escape quotes
                String r = SUMMARIES[i].replace("\"", "\"\"");
                fw.append("\"").append(String.valueOf(i + 1)).append("\",");
                fw.append("\"").append(q).append("\",");
                fw.append("\"").append(r).append("\"\n");
            }
            fw.flush();
        }
    }
}

