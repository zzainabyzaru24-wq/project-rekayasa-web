import java.util.Scanner;

public class perkalian {
    public static void main(String[] args) {
        Scanner inputScanner = new Scanner(System.in);

        // Input nama
        System.out.print("Masukkan nama: ");
        String nama = inputScanner.nextLine();

        // Input kelas
        System.out.print("Masukkan kelas: ");
        String kelas = inputScanner.nextLine();

        // Input angka
        System.out.print("Masukkan angka pertama: ");
        double angka1 = inputScanner.nextDouble();

        System.out.print("Masukkan angka kedua: ");
        double angka2 = inputScanner.nextDouble();

        // Operasi hitung
        double hasilTambah = angka1 + angka2;
        double hasilKurang = angka1 - angka2;
        double hasilKali   = angka1 * angka2;
        double hasilBagi   = angka1 / angka2;

        // Output
        System.out.println("\n=== Hasil Perhitungan ===");
        System.out.println("Nama  : " + nama);
        System.out.println("Kelas : " + kelas);
        System.out.println("Angka 1: " + angka1);
        System.out.println("Angka 2: " + angka2);
        System.out.println("Tambah : " + hasilTambah);
        System.out.println("Kurang : " + hasilKurang);
        System.out.println("Kali   : " + hasilKali);
        System.out.printf("Bagi   : %.2f\n", hasilBagi); // tampilkan 2 angka di belakang koma
    }
}