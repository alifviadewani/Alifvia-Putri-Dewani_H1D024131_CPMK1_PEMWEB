-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Waktu pembuatan: 24 Mar 2026 pada 17.09
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `klinik-kita_db`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `queue_number` int(11) NOT NULL,
  `status` enum('pending','process','completed','cancelled') DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `complaint` text DEFAULT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `date`, `queue_number`, `status`, `notes`, `complaint`, `diagnosis`, `prescription`) VALUES
(6, 3, 3, '2026-03-24', 1, 'completed', NULL, 'nyeri dada', NULL, NULL),
(8, 3, 3, '2026-03-24', 2, 'completed', NULL, 'nyeri dada', NULL, NULL),
(9, 5, 15, '2026-03-24', 1, 'completed', NULL, 'sakit perut', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) DEFAULT NULL,
  `schedule_days` varchar(100) DEFAULT NULL,
  `schedule_time` varchar(50) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `name`, `specialization`, `schedule_days`, `schedule_time`, `consultation_fee`) VALUES
(3, 3, 'dr.eko susilo', 'Jantung', NULL, NULL, NULL),
(4, NULL, 'dr.ani putri', 'Bedah', NULL, NULL, NULL),
(13, 12, 'andika', 'Gigi', NULL, NULL, NULL),
(14, 14, 'naufal', 'Anak', NULL, NULL, NULL),
(15, 15, 'vina', 'Anak', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `medical_records`
--

CREATE TABLE `medical_records` (
  `id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `diagnosis` text NOT NULL,
  `prescription` text NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `medical_references`
--

CREATE TABLE `medical_references` (
  `id` int(11) NOT NULL,
  `symptom` varchar(100) DEFAULT NULL,
  `diagnosis` varchar(255) DEFAULT NULL,
  `prescription` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `medical_references`
--

INSERT INTO `medical_references` (`id`, `symptom`, `diagnosis`, `prescription`) VALUES
(1, 'Demam', 'Influenza / Febris', 'Paracetamol 500mg, Vitamin C'),
(2, 'Batuk', 'ISPA / Batuk Pilek', 'Ambroxol Sirup, OBH'),
(3, 'Sakit Gigi', 'Pulpitis / Gigi Berlubang', 'Asam Mefenamat, Cataflam'),
(4, 'Nyeri Dada', 'Angina Pektoris / Gejala Jantung Koroner', 'Isosorbide Dinitrate 5mg, Aspirin 80mg'),
(5, 'Sesak Nafas Berdebar', 'Palpitasi / Aritmia', 'Bisoprolol 5mg, Digoxin'),
(6, 'Pusing dan Lemas', 'Anemia / Hipotensi', 'Sangobion, Vitamin B Complex'),
(7, 'Nyeri Lambung', 'Gastritis / Maag Kronis', 'Antasida Doen, Omeprazole 20mg'),
(8, 'Gigi Berlubang Nut-nut', 'Pulpitis Akut', 'Asam Mefenamat 500mg, Clindamycin 300mg'),
(9, 'Gusi Bengkak', 'Gingivitis / Abses Gigi', 'Cataflam 50mg, Amoxicillin 500mg'),
(10, 'Anak Demam Tinggi', 'Febris / Gejala Tipus', 'Sanmol Drop / Syrup, Termorex'),
(11, 'Anak Batuk Pilek', 'Common Cold Kids', 'Anacetine Syrup, Alco Drop');

-- --------------------------------------------------------

--
-- Struktur dari tabel `patients`
--

CREATE TABLE `patients` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `birth_date` date DEFAULT NULL,
  `gender` enum('L','P') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `blood_type` varchar(5) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `patients`
--

INSERT INTO `patients` (`id`, `user_id`, `name`, `nik`, `birth_date`, `gender`, `address`, `phone`, `blood_type`) VALUES
(3, 9, 'ari zahra nur', '8362986473554725', '2000-04-23', '', 'jakarta', '082673395323', NULL),
(5, 16, 'vabi putri', '7578898698787987', '2000-09-13', '', 'jl. melati', '082673395323', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','dokter','pasien') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$CIQUYR/SAvjnoFFdE.snxe5f5pDVCux4H7jM6/M/IdP3ZdYkMdwkC', NULL, 'admin', '2026-03-22 15:44:09'),
(2, 'admin1', '$2y$10$JXqHrsaPejWAGLsjrrGbxuJHVTvEuNBaRFx2I45fRLFh9FJ67OA3e', NULL, 'admin', '2026-03-24 09:45:00'),
(3, 'dr.eko susilo', '$2y$10$4FUz1UC2D.yiSsMTlgmfPeKGHi19r0SDJd/O5XK2fTjTQITWXSs1W', NULL, 'dokter', '2026-03-24 10:07:17'),
(4, 'dr.ani putri', '$2y$10$o/1rs.ZX4dtm.G6sbz6/KuGn5mHgoGoCRXOYpIQt/FIPGrA.LSmdC', NULL, 'dokter', '2026-03-24 10:22:17'),
(9, 'ari', '$2y$10$/321sQE5TVUg43EEwnMUYe8akb8QH.OJDQue5XgwfDSvQGwVxE1j2', NULL, 'pasien', '2026-03-24 10:33:02'),
(10, 'ati', '$2y$10$E779BRXKJBMAcWRASUCn6uww4r6InWOMVZqCIkmNQvHzREReTvMVC', NULL, 'admin', '2026-03-24 10:52:12'),
(11, 'nur', '$2y$10$rxfTrcuEPE4jn/JfCpp/wOOBQgSO2vXG0oN1QACmWUA68NjWOI2FS', NULL, 'pasien', '2026-03-24 12:02:43'),
(12, 'andika', '$2y$10$MDZ6Ck4E0Qn21d8l8DzLT.MqWybEcoCxEVXPP0Ix0jr9CCevZ3JSe', NULL, 'dokter', '2026-03-24 12:03:05'),
(13, 'admin2', '$2y$10$O/xDjn.voDw2VUTRQExe1O9Yz49tsrKyFxKnuh9ynchdAKhSVP93u', NULL, 'admin', '2026-03-24 14:08:11'),
(14, 'naufal', '$2y$10$8.4Hria5A8REQH.wkWJDBekvKOET2fejg6PhOSYvMpFkMO2InKida', NULL, 'dokter', '2026-03-24 14:09:38'),
(15, 'vina', '$2y$10$HW70RIDPKD2.Nfiqjv9PCe1zVO9f/9ZUT3EuThuf88F3i7dzIJbre', NULL, 'dokter', '2026-03-24 14:11:06'),
(16, 'vabi', '$2y$10$FLDck1lYXbYmVumCnBRhXu3THPEeslI2o46b1viseBg3PaANawise', NULL, 'pasien', '2026-03-24 14:12:00');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indeks untuk tabel `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indeks untuk tabel `medical_references`
--
ALTER TABLE `medical_references`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `nik` (`nik`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `medical_references`
--
ALTER TABLE `medical_references`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `patients`
--
ALTER TABLE `patients`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `medical_records_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
