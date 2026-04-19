-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 12, 2026 at 07:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sispak_disc`
--

-- --------------------------------------------------------

--
-- Table structure for table `hasil_disc`
--

CREATE TABLE `hasil_disc` (
  `id_hasil` int(11) NOT NULL,
  `id_peserta` int(11) DEFAULT NULL,
  `id_jadwal` int(11) DEFAULT NULL,
  `level_d` varchar(20) DEFAULT NULL,
  `level_i` varchar(20) DEFAULT NULL,
  `level_s` varchar(20) DEFAULT NULL,
  `level_c` varchar(20) DEFAULT NULL,
  `rekomendasi_posisi` varchar(100) DEFAULT NULL,
  `kesesuaian` text DEFAULT NULL,
  `tanggal_hasil` datetime DEFAULT current_timestamp(),
  `skor_d` int(11) DEFAULT 0,
  `skor_i` int(11) DEFAULT 0,
  `skor_s` int(11) DEFAULT 0,
  `skor_c` int(11) DEFAULT 0,
  `nilai_akhir` decimal(5,3) DEFAULT NULL,
  `tipe_kepribadian` varchar(10) DEFAULT NULL,
  `most_d` int(11) DEFAULT 0,
  `most_i` int(11) DEFAULT 0,
  `most_s` int(11) DEFAULT 0,
  `most_c` int(11) DEFAULT 0,
  `least_d` int(11) DEFAULT 0,
  `least_i` int(11) DEFAULT 0,
  `least_s` int(11) DEFAULT 0,
  `least_c` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `hasil_disc`
--

INSERT INTO `hasil_disc` (`id_hasil`, `id_peserta`, `id_jadwal`, `level_d`, `level_i`, `level_s`, `level_c`, `rekomendasi_posisi`, `kesesuaian`, `tanggal_hasil`, `skor_d`, `skor_i`, `skor_s`, `skor_c`, `nilai_akhir`, `tipe_kepribadian`, `most_d`, `most_i`, `most_s`, `most_c`, `least_d`, `least_i`, `least_s`, `least_c`) VALUES
(46, 69, 58, NULL, NULL, NULL, NULL, 'Sales & Marketing ', NULL, '2026-04-09 11:45:51', 0, 4, -3, -1, 52.292, 'ID', 8, 10, 1, 5, 8, 6, 4, 6),
(47, 70, 61, NULL, NULL, NULL, NULL, 'Sales & Marketing ', NULL, '2026-04-09 12:43:22', -1, 4, -1, -2, 51.667, 'ID', 9, 9, 3, 3, 10, 5, 4, 5),
(49, 72, 67, NULL, NULL, NULL, NULL, 'HR & GA', NULL, '2026-04-13 00:01:59', -2, 1, 2, -1, 50.833, 'SI', 9, 6, 3, 6, 11, 5, 1, 7);

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_ujian`
--

CREATE TABLE `jadwal_ujian` (
  `id_jadwal` int(11) NOT NULL,
  `nama_jadwal` varchar(100) NOT NULL,
  `tanggal` date DEFAULT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `lokasi` varchar(100) DEFAULT NULL,
  `status` enum('belum_mulai','sedang_ujian','selesai') DEFAULT 'belum_mulai',
  `dibuat_oleh` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `jadwal_ujian`
--

INSERT INTO `jadwal_ujian` (`id_jadwal`, `nama_jadwal`, `tanggal`, `jam_mulai`, `jam_selesai`, `lokasi`, `status`, `dibuat_oleh`, `created_at`) VALUES
(58, 'Asesmen Karyawan Berkala I', '2026-04-09', '11:43:00', '12:13:00', 'Kantor PT Digitama Sinergi Indonesia', 'sedang_ujian', 67, '2026-04-09 04:43:53'),
(61, 'Mutasi besar besaran', '2026-04-09', '12:40:00', '13:10:00', 'Kantor PT Digitama Sinergi Indonesia', 'sedang_ujian', 67, '2026-04-09 05:40:37'),
(67, 'Mutasi besar besaran', '2026-04-13', '00:00:00', '00:30:00', 'Kantor PT Digitama Sinergi Indonesia', 'sedang_ujian', 64, '2026-04-12 17:00:45');

-- --------------------------------------------------------

--
-- Table structure for table `jawaban_ujian`
--

CREATE TABLE `jawaban_ujian` (
  `id_jawaban` int(11) NOT NULL,
  `id_peserta` int(11) DEFAULT NULL,
  `id_soal` int(11) DEFAULT NULL,
  `nilai` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `jawaban_ujian`
--

INSERT INTO `jawaban_ujian` (`id_jawaban`, `id_peserta`, `id_soal`, `nilai`) VALUES
(289, 69, 1117, 1),
(290, 69, 1118, -1),
(291, 69, 1119, 0),
(292, 69, 1120, 0),
(293, 69, 1121, -1),
(294, 69, 1122, 1),
(295, 69, 1123, 0),
(296, 69, 1124, 0),
(297, 69, 1125, 0),
(298, 69, 1126, 0),
(299, 69, 1127, -1),
(300, 69, 1128, 1),
(301, 69, 1129, 1),
(302, 69, 1130, -1),
(303, 69, 1131, 0),
(304, 69, 1132, 0),
(305, 69, 1133, -1),
(306, 69, 1134, 1),
(307, 69, 1135, 0),
(308, 69, 1136, 0),
(309, 69, 1137, 0),
(310, 69, 1138, 0),
(311, 69, 1139, 1),
(312, 69, 1140, -1),
(313, 69, 1141, 1),
(314, 69, 1142, -1),
(315, 69, 1143, 0),
(316, 69, 1144, 0),
(317, 69, 1145, 0),
(318, 69, 1146, -1),
(319, 69, 1147, 0),
(320, 69, 1148, 1),
(321, 69, 1149, -1),
(322, 69, 1150, 1),
(323, 69, 1151, 0),
(324, 69, 1152, 0),
(325, 69, 1153, 0),
(326, 69, 1154, 1),
(327, 69, 1155, 0),
(328, 69, 1156, -1),
(329, 69, 1157, 1),
(330, 69, 1158, -1),
(331, 69, 1159, 0),
(332, 69, 1160, 0),
(333, 69, 1161, 0),
(334, 69, 1162, 0),
(335, 69, 1163, -1),
(336, 69, 1164, 1),
(337, 69, 1165, -1),
(338, 69, 1166, 1),
(339, 69, 1167, 0),
(340, 69, 1168, 0),
(341, 69, 1169, 1),
(342, 69, 1170, 0),
(343, 69, 1171, 0),
(344, 69, 1172, -1),
(345, 69, 1173, 0),
(346, 69, 1174, 1),
(347, 69, 1175, 0),
(348, 69, 1176, -1),
(349, 69, 1177, 0),
(350, 69, 1178, 0),
(351, 69, 1179, -1),
(352, 69, 1180, 1),
(353, 69, 1181, -1),
(354, 69, 1182, 1),
(355, 69, 1183, 0),
(356, 69, 1184, 0),
(357, 69, 1185, 1),
(358, 69, 1186, 0),
(359, 69, 1187, 0),
(360, 69, 1188, -1),
(361, 69, 1189, -1),
(362, 69, 1190, 1),
(363, 69, 1191, 0),
(364, 69, 1192, 0),
(365, 69, 1193, 1),
(366, 69, 1194, 0),
(367, 69, 1195, 0),
(368, 69, 1196, -1),
(369, 69, 1197, -1),
(370, 69, 1198, 0),
(371, 69, 1199, 0),
(372, 69, 1200, 1),
(373, 69, 1201, 0),
(374, 69, 1202, 1),
(375, 69, 1203, -1),
(376, 69, 1204, 0),
(377, 69, 1205, 1),
(378, 69, 1206, -1),
(379, 69, 1207, 0),
(380, 69, 1208, 0),
(381, 69, 1209, -1),
(382, 69, 1210, 1),
(383, 69, 1211, 0),
(384, 69, 1212, 0),
(385, 70, 1117, 1),
(386, 70, 1118, -1),
(387, 70, 1119, 0),
(388, 70, 1120, 0),
(389, 70, 1121, -1),
(390, 70, 1122, 1),
(391, 70, 1123, 0),
(392, 70, 1124, 0),
(393, 70, 1125, 1),
(394, 70, 1126, 0),
(395, 70, 1127, 0),
(396, 70, 1128, -1),
(397, 70, 1129, -1),
(398, 70, 1130, 1),
(399, 70, 1131, 0),
(400, 70, 1132, 0),
(401, 70, 1133, 0),
(402, 70, 1134, 0),
(403, 70, 1135, -1),
(404, 70, 1136, 1),
(405, 70, 1137, 1),
(406, 70, 1138, -1),
(407, 70, 1139, 0),
(408, 70, 1140, 0),
(409, 70, 1141, -1),
(410, 70, 1142, 0),
(411, 70, 1143, 0),
(412, 70, 1144, 1),
(413, 70, 1145, 0),
(414, 70, 1146, 1),
(415, 70, 1147, -1),
(416, 70, 1148, 0),
(417, 70, 1149, 1),
(418, 70, 1150, 0),
(419, 70, 1151, 0),
(420, 70, 1152, -1),
(421, 70, 1153, -1),
(422, 70, 1154, 0),
(423, 70, 1155, 0),
(424, 70, 1156, 1),
(425, 70, 1157, 0),
(426, 70, 1158, 1),
(427, 70, 1159, -1),
(428, 70, 1160, 0),
(429, 70, 1161, -1),
(430, 70, 1162, 1),
(431, 70, 1163, 0),
(432, 70, 1164, 0),
(433, 70, 1165, 1),
(434, 70, 1166, -1),
(435, 70, 1167, 0),
(436, 70, 1168, 0),
(437, 70, 1169, 1),
(438, 70, 1170, -1),
(439, 70, 1171, 0),
(440, 70, 1172, 0),
(441, 70, 1173, -1),
(442, 70, 1174, 1),
(443, 70, 1175, 0),
(444, 70, 1176, 0),
(445, 70, 1177, 0),
(446, 70, 1178, 0),
(447, 70, 1179, 1),
(448, 70, 1180, -1),
(449, 70, 1181, -1),
(450, 70, 1182, 1),
(451, 70, 1183, 0),
(452, 70, 1184, 0),
(453, 70, 1185, -1),
(454, 70, 1186, 0),
(455, 70, 1187, 1),
(456, 70, 1188, 0),
(457, 70, 1189, 1),
(458, 70, 1190, 0),
(459, 70, 1191, 0),
(460, 70, 1192, -1),
(461, 70, 1193, 0),
(462, 70, 1194, 1),
(463, 70, 1195, -1),
(464, 70, 1196, 0),
(465, 70, 1197, -1),
(466, 70, 1198, 0),
(467, 70, 1199, 1),
(468, 70, 1200, 0),
(469, 70, 1201, 1),
(470, 70, 1202, 0),
(471, 70, 1203, 0),
(472, 70, 1204, -1),
(473, 70, 1205, -1),
(474, 70, 1206, 1),
(475, 70, 1207, 0),
(476, 70, 1208, 0),
(477, 70, 1209, 1),
(478, 70, 1210, -1),
(479, 70, 1211, 0),
(480, 70, 1212, 0),
(481, 71, 1117, 0),
(482, 71, 1118, 0),
(483, 71, 1119, 1),
(484, 71, 1120, -1),
(485, 71, 1121, 0),
(486, 71, 1122, -1),
(487, 71, 1123, 1),
(488, 71, 1124, 0),
(489, 71, 1125, -1),
(490, 71, 1126, 0),
(491, 71, 1127, 0),
(492, 71, 1128, 1),
(493, 71, 1129, 0),
(494, 71, 1130, 1),
(495, 71, 1131, -1),
(496, 71, 1132, 0),
(497, 71, 1133, 0),
(498, 71, 1134, 0),
(499, 71, 1135, -1),
(500, 71, 1136, 1),
(501, 71, 1137, -1),
(502, 71, 1138, 1),
(503, 71, 1139, 0),
(504, 71, 1140, 0),
(505, 71, 1141, 1),
(506, 71, 1142, 0),
(507, 71, 1143, 0),
(508, 71, 1144, -1),
(509, 71, 1145, -1),
(510, 71, 1146, 1),
(511, 71, 1147, 0),
(512, 71, 1148, 0),
(513, 71, 1149, 0),
(514, 71, 1150, 0),
(515, 71, 1151, -1),
(516, 71, 1152, 1),
(517, 71, 1153, -1),
(518, 71, 1154, 1),
(519, 71, 1155, 0),
(520, 71, 1156, 0),
(521, 71, 1157, 0),
(522, 71, 1158, 0),
(523, 71, 1159, -1),
(524, 71, 1160, 1),
(525, 71, 1161, -1),
(526, 71, 1162, 1),
(527, 71, 1163, 0),
(528, 71, 1164, 0),
(529, 71, 1165, 0),
(530, 71, 1166, 0),
(531, 71, 1167, -1),
(532, 71, 1168, 1),
(533, 71, 1169, -1),
(534, 71, 1170, 1),
(535, 71, 1171, 0),
(536, 71, 1172, 0),
(537, 71, 1173, 0),
(538, 71, 1174, 0),
(539, 71, 1175, -1),
(540, 71, 1176, 1),
(541, 71, 1177, 0),
(542, 71, 1178, -1),
(543, 71, 1179, 1),
(544, 71, 1180, 0),
(545, 71, 1181, 0),
(546, 71, 1182, 1),
(547, 71, 1183, -1),
(548, 71, 1184, 0),
(549, 71, 1185, 1),
(550, 71, 1186, -1),
(551, 71, 1187, 0),
(552, 71, 1188, 0),
(553, 71, 1189, 1),
(554, 71, 1190, -1),
(555, 71, 1191, 0),
(556, 71, 1192, 0),
(557, 71, 1193, -1),
(558, 71, 1194, 1),
(559, 71, 1195, 0),
(560, 71, 1196, 0),
(561, 71, 1197, 1),
(562, 71, 1198, -1),
(563, 71, 1199, 0),
(564, 71, 1200, 0),
(565, 71, 1201, -1),
(566, 71, 1202, 1),
(567, 71, 1203, 0),
(568, 71, 1204, 0),
(569, 71, 1205, 0),
(570, 71, 1206, 0),
(571, 71, 1207, -1),
(572, 71, 1208, 1),
(573, 71, 1209, 0),
(574, 71, 1210, 1),
(575, 71, 1211, 0),
(576, 71, 1212, -1),
(577, 72, 1117, -1),
(578, 72, 1118, 1),
(579, 72, 1119, 0),
(580, 72, 1120, 0),
(581, 72, 1121, 0),
(582, 72, 1122, 1),
(583, 72, 1123, 0),
(584, 72, 1124, -1),
(585, 72, 1125, 1),
(586, 72, 1126, -1),
(587, 72, 1127, 0),
(588, 72, 1128, 0),
(589, 72, 1129, -1),
(590, 72, 1130, 0),
(591, 72, 1131, 0),
(592, 72, 1132, 1),
(593, 72, 1133, 1),
(594, 72, 1134, 0),
(595, 72, 1135, 0),
(596, 72, 1136, -1),
(597, 72, 1137, -1),
(598, 72, 1138, 1),
(599, 72, 1139, 0),
(600, 72, 1140, 0),
(601, 72, 1141, -1),
(602, 72, 1142, 0),
(603, 72, 1143, 0),
(604, 72, 1144, 1),
(605, 72, 1145, 1),
(606, 72, 1146, 0),
(607, 72, 1147, 0),
(608, 72, 1148, -1),
(609, 72, 1149, 1),
(610, 72, 1150, -1),
(611, 72, 1151, 0),
(612, 72, 1152, 0),
(613, 72, 1153, 0),
(614, 72, 1154, -1),
(615, 72, 1155, 1),
(616, 72, 1156, 0),
(617, 72, 1157, -1),
(618, 72, 1158, 0),
(619, 72, 1159, 0),
(620, 72, 1160, 1),
(621, 72, 1161, 1),
(622, 72, 1162, 0),
(623, 72, 1163, 0),
(624, 72, 1164, -1),
(625, 72, 1165, -1),
(626, 72, 1166, 1),
(627, 72, 1167, 0),
(628, 72, 1168, 0),
(629, 72, 1169, 0),
(630, 72, 1170, 0),
(631, 72, 1171, -1),
(632, 72, 1172, 1),
(633, 72, 1173, 1),
(634, 72, 1174, 0),
(635, 72, 1175, 0),
(636, 72, 1176, -1),
(637, 72, 1177, -1),
(638, 72, 1178, 1),
(639, 72, 1179, 0),
(640, 72, 1180, 0),
(641, 72, 1181, -1),
(642, 72, 1182, 0),
(643, 72, 1183, 0),
(644, 72, 1184, 1),
(645, 72, 1185, 1),
(646, 72, 1186, 0),
(647, 72, 1187, 0),
(648, 72, 1188, -1),
(649, 72, 1189, 0),
(650, 72, 1190, -1),
(651, 72, 1191, 1),
(652, 72, 1192, 0),
(653, 72, 1193, 1),
(654, 72, 1194, 0),
(655, 72, 1195, 0),
(656, 72, 1196, -1),
(657, 72, 1197, -1),
(658, 72, 1198, 1),
(659, 72, 1199, 0),
(660, 72, 1200, 0),
(661, 72, 1201, -1),
(662, 72, 1202, 0),
(663, 72, 1203, 1),
(664, 72, 1204, 0),
(665, 72, 1205, -1),
(666, 72, 1206, 0),
(667, 72, 1207, 0),
(668, 72, 1208, 1),
(669, 72, 1209, 1),
(670, 72, 1210, -1),
(671, 72, 1211, 0),
(672, 72, 1212, 0);

-- --------------------------------------------------------

--
-- Table structure for table `log_login`
--

CREATE TABLE `log_login` (
  `id_log` int(11) NOT NULL,
  `id_user` int(11) DEFAULT NULL,
  `waktu_login` datetime DEFAULT NULL,
  `ip_address` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `log_login`
--

INSERT INTO `log_login` (`id_log`, `id_user`, `waktu_login`, `ip_address`) VALUES
(109, 1, '2026-02-20 10:55:45', '::1'),
(118, 1, '2026-02-21 00:07:44', '::1'),
(127, 1, '2026-02-21 04:21:55', '::1'),
(129, 1, '2026-02-21 15:29:40', '::1'),
(140, 1, '2026-02-21 18:54:31', '::1'),
(145, 1, '2026-02-21 22:57:53', '::1'),
(151, 1, '2026-02-22 16:52:20', '::1'),
(156, 1, '2026-02-22 18:28:51', '::1'),
(161, 1, '2026-02-23 03:59:03', '::1'),
(167, 1, '2026-02-23 16:33:12', '::1'),
(172, 1, '2026-02-23 19:30:22', '::1'),
(183, 1, '2026-02-24 08:54:50', '::1'),
(185, 1, '2026-02-24 08:56:03', '::1'),
(186, 1, '2026-02-24 17:30:20', '::1'),
(190, 1, '2026-02-24 20:35:39', '::1'),
(193, 1, '2026-02-24 21:08:39', '::1'),
(209, 1, '2026-02-26 00:50:58', '::1'),
(213, 1, '2026-02-26 02:27:03', '::1'),
(216, 1, '2026-02-26 09:04:34', '::1'),
(217, 1, '2026-02-26 09:06:58', '::1'),
(221, 1, '2026-02-26 09:28:50', '::1'),
(225, 1, '2026-02-26 20:56:36', '::1'),
(227, 1, '2026-02-26 21:06:27', '::1'),
(228, 1, '2026-02-26 21:13:57', '::1'),
(230, 1, '2026-03-01 01:06:15', '::1'),
(236, 1, '2026-03-01 05:10:35', '::1'),
(238, 1, '2026-03-01 13:43:25', '::1'),
(248, 1, '2026-03-02 21:25:06', '::1'),
(257, 1, '2026-03-06 08:24:51', '::1'),
(259, 1, '2026-03-06 08:40:08', '::1'),
(262, 1, '2026-03-07 21:20:33', '::1'),
(266, 1, '2026-03-10 13:41:44', '127.0.0.1'),
(267, 1, '2026-03-10 13:42:38', '127.0.0.1'),
(276, 1, '2026-03-12 00:23:53', '::1'),
(279, 1, '2026-03-12 16:56:53', '::1'),
(281, 1, '2026-03-12 17:03:22', '::1'),
(284, 1, '2026-03-22 15:42:31', '::1'),
(289, 1, '2026-04-01 20:52:40', '::1'),
(292, 1, '2026-04-01 22:29:40', '::1'),
(294, 1, '2026-04-01 23:45:37', '::1'),
(296, 1, '2026-04-02 00:20:05', '::1'),
(298, 1, '2026-04-02 08:56:07', '::1'),
(301, 1, '2026-04-02 09:28:05', '::1'),
(306, 1, '2026-04-05 22:29:03', '::1'),
(310, 1, '2026-04-08 18:24:09', '::1'),
(314, 1, '2026-04-08 18:37:20', '::1'),
(317, 1, '2026-04-08 19:54:24', '::1'),
(318, 64, '2026-04-08 19:56:25', '::1'),
(319, 65, '2026-04-08 19:57:27', '::1'),
(320, 66, '2026-04-08 20:00:40', '::1'),
(321, 1, '2026-04-09 11:28:30', '::1'),
(322, 1, '2026-04-09 11:40:10', '::1'),
(323, 68, '2026-04-09 11:42:09', '::1'),
(324, 67, '2026-04-09 11:42:44', '::1'),
(325, 67, '2026-04-09 12:16:35', '::1'),
(326, 65, '2026-04-09 12:26:42', '::1'),
(327, 1, '2026-04-09 12:27:10', '::1'),
(328, 65, '2026-04-09 12:28:11', '::1'),
(329, 1, '2026-04-09 12:34:55', '::1'),
(330, 69, '2026-04-09 12:35:20', '::1'),
(331, 69, '2026-04-09 12:38:10', '::1'),
(332, 67, '2026-04-09 12:46:18', '::1'),
(333, 67, '2026-04-09 12:47:41', '::1'),
(334, 64, '2026-04-09 12:48:42', '::1'),
(335, 1, '2026-04-12 23:41:56', '::1'),
(336, 70, '2026-04-12 23:42:10', '::1'),
(337, 64, '2026-04-12 23:42:38', '::1');

-- --------------------------------------------------------

--
-- Table structure for table `peserta`
--

CREATE TABLE `peserta` (
  `id_peserta` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `jabatan_sekarang` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `peserta`
--

INSERT INTO `peserta` (`id_peserta`, `id_user`, `jabatan_sekarang`) VALUES
(69, 68, 'Sales & Marketing'),
(70, 69, 'Production'),
(71, 67, 'Sales & Markering'),
(72, 70, 'Production');

-- --------------------------------------------------------

--
-- Table structure for table `peserta_jadwal`
--

CREATE TABLE `peserta_jadwal` (
  `id` int(11) NOT NULL,
  `id_jadwal` int(11) NOT NULL,
  `id_peserta` int(11) NOT NULL,
  `status` enum('terdaftar','sudah_ujian') NOT NULL DEFAULT 'terdaftar',
  `waktu_mulai` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `peserta_jadwal`
--

INSERT INTO `peserta_jadwal` (`id`, `id_jadwal`, `id_peserta`, `status`, `waktu_mulai`) VALUES
(68, 58, 69, 'sudah_ujian', '2026-04-09 11:44:30'),
(72, 61, 70, 'sudah_ujian', '2026-04-09 12:41:31'),
(78, 67, 72, 'sudah_ujian', '2026-04-13 00:00:52');

-- --------------------------------------------------------

--
-- Table structure for table `rule_pakar`
--

CREATE TABLE `rule_pakar` (
  `id_rule` int(11) NOT NULL,
  `kode_posisi` varchar(10) DEFAULT NULL,
  `nama_posisi` varchar(100) DEFAULT NULL,
  `bobot_d` decimal(3,2) DEFAULT NULL,
  `bobot_i` decimal(3,2) DEFAULT NULL,
  `bobot_s` decimal(3,2) DEFAULT NULL,
  `bobot_c` decimal(3,2) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `rule_pakar`
--

INSERT INTO `rule_pakar` (`id_rule`, `kode_posisi`, `nama_posisi`, `bobot_d`, `bobot_i`, `bobot_s`, `bobot_c`, `deskripsi`) VALUES
(3, 'J001', 'Sales & Marketing ', 0.25, 0.45, 0.15, 0.15, 'Sales & Marketing membutuhkan orang yang persuasif, antusias, berorientasi hasil, mudah bergaul, dan berani mengambil inisiatif untuk membujuk dan mempengaruhi orang lain.'),
(4, 'J002', 'Finance & Admin ', 0.10, 0.10, 0.20, 0.60, 'Finance & Admin memerlukan ketelitian tinggi, sistematis, patuh pada aturan dan prosedur, analitis, serta berorientasi pada akurasi dan detail.'),
(6, 'J004', 'Production', 0.20, 0.10, 0.40, 0.30, 'Production memerlukan fokus pada hasil, efisiensi, kepatuhan pada SOP dan standar kualitas, konsistensi, disiplin, serta orientasi pada target produksi dengan kualitas tinggi.'),
(8, 'J003', 'HR & GA', 0.20, 0.35, 0.30, 0.15, 'Posisi HR & GA membutuhkan pribadi yang komunikatif dan mudah membangun hubungan, sehingga bobot Influence (0.35) lebih dominan. Peran ini juga menuntut kesabaran dan empati dalam menghadapi berbagai karakter karyawan, sehingga Steadiness (0.30) cukup tinggi. Ketelitian tetap diperlukan dalam mengelola administrasi dan kebijakan perusahaan (Compliance 0.20), sementara Dominance (0.15) dibutuhkan secukupnya untuk menjaga ketegasan tanpa menghilangkan pendekatan yang suportif dan kolaboratif.');

-- --------------------------------------------------------

--
-- Table structure for table `soal_disc`
--

CREATE TABLE `soal_disc` (
  `id_soal` int(11) NOT NULL,
  `nomor` int(11) NOT NULL,
  `pernyataan` text DEFAULT NULL,
  `tipe` enum('D','I','S','C') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `soal_disc`
--

INSERT INTO `soal_disc` (`id_soal`, `nomor`, `pernyataan`, `tipe`) VALUES
(1117, 1, 'Saya suka mengambil keputusan dengan cepat', 'D'),
(1118, 1, 'Saya mudah bergaul dengan orang baru', 'I'),
(1119, 1, 'Saya sabar dalam menghadapi situasi', 'S'),
(1120, 1, 'Saya teliti dalam bekerja', 'C'),
(1121, 2, 'Saya merasa nyaman memimpin sebuah kelompok', 'D'),
(1122, 2, 'Saya senang berbicara di depan banyak orang', 'I'),
(1123, 2, 'Saya lebih suka lingkungan kerja yang stabil', 'S'),
(1124, 2, 'Saya memperhatikan detail', 'C'),
(1125, 3, 'Saya berani menghadapi tantangan baru', 'D'),
(1126, 3, 'Saya menikmati suasana kerja yang menyenangkan', 'I'),
(1127, 3, 'Saya setia pada tim dan organisasi', 'S'),
(1128, 3, 'Saya mengikuti aturan dengan ketat', 'C'),
(1129, 4, 'Saya fokus pada hasil daripada proses', 'D'),
(1130, 4, 'Saya mudah mengekspresikan perasaan', 'I'),
(1131, 4, 'Saya pendengar yang baik', 'S'),
(1132, 4, 'Saya menganalisis sebelum mengambil keputusan', 'C'),
(1133, 5, 'Saya tidak ragu menyampaikan pendapat secara langsung', 'D'),
(1134, 5, 'Saya suka memberi semangat kepada orang lain', 'I'),
(1135, 5, 'Saya tidak suka konflik', 'S'),
(1136, 5, 'Saya menyukai data dan fakta', 'C'),
(1137, 6, 'Saya suka mengendalikan situasi', 'D'),
(1138, 6, 'Saya optimis dalam menghadapi situasi', 'I'),
(1139, 6, 'Saya bekerja dengan ritme yang konsisten', 'S'),
(1140, 6, 'Saya bekerja dengan standar yang tinggi', 'C'),
(1141, 7, 'Saya termotivasi oleh target yang menantang', 'D'),
(1142, 7, 'Saya mudah membangun relasi', 'I'),
(1143, 7, 'Saya mendukung keputusan tim', 'S'),
(1144, 7, 'Saya berhati-hati dalam bertindak', 'C'),
(1145, 8, 'Saya lebih suka bertindak daripada menunggu', 'D'),
(1146, 8, 'Saya lebih suka bekerja bersama orang lain', 'I'),
(1147, 8, 'Saya lebih nyaman mengikuti prosedur yang ada', 'S'),
(1148, 8, 'Saya fokus pada ketepatan hasil', 'C'),
(1149, 9, 'Saya tegas saat mengambil keputusan', 'D'),
(1150, 9, 'Saya antusias memulai hal baru', 'I'),
(1151, 9, 'Saya tenang dalam menghadapi tekanan', 'S'),
(1152, 9, 'Saya suka bekerja dengan sistem yang jelas', 'C'),
(1153, 10, 'Saya menyukai kompetisi', 'D'),
(1154, 10, 'Saya senang menjadi pusat perhatian', 'I'),
(1155, 10, 'Saya peduli pada perasaan orang lain', 'S'),
(1156, 10, 'Saya memastikan pekerjaan bebas dari kesalahan', 'C'),
(1157, 11, 'Saya tidak mudah terpengaruh oleh pendapat orang lain', 'D'),
(1158, 11, 'Saya ekspresif saat berbicara', 'I'),
(1159, 11, 'Saya menghindari perubahan mendadak', 'S'),
(1160, 11, 'Saya berpikir logis dan objektif', 'C'),
(1161, 12, 'Saya cepat mengambil alih jika situasi tidak berjalan baik', 'D'),
(1162, 12, 'Saya cepat merasa akrab dengan orang lain', 'I'),
(1163, 12, 'Saya dapat diandalkan', 'S'),
(1164, 12, 'Saya menyukai perencanaan yang matang', 'C'),
(1165, 13, 'Saya percaya diri dalam kondisi penuh tekanan', 'D'),
(1166, 13, 'Saya suka suasana kerja yang penuh interaksi', 'I'),
(1167, 13, 'Saya sabar menunggu hasil', 'S'),
(1168, 13, 'Saya memeriksa ulang pekerjaan saya', 'C'),
(1169, 14, 'Saya berani mengambil risiko', 'D'),
(1170, 14, 'Saya persuasif dalam menyampaikan ide', 'I'),
(1171, 14, 'Saya menghargai kerja sama', 'S'),
(1172, 14, 'Saya tidak suka pekerjaan yang asal-asalan', 'C'),
(1173, 15, 'Saya ingin hasil yang cepat', 'D'),
(1174, 15, 'Saya mudah tertawa dan bercanda', 'I'),
(1175, 15, 'Saya tidak terburu-buru mengambil keputusan', 'S'),
(1176, 15, 'Saya taat pada prosedur', 'C'),
(1177, 16, 'Saya tidak suka terlalu banyak aturan', 'D'),
(1178, 16, 'Saya senang memotivasi tim', 'I'),
(1179, 16, 'Saya suka membantu orang lain', 'S'),
(1180, 16, 'Saya menghindari risiko yang tidak perlu', 'C'),
(1181, 17, 'Saya suka tantangan yang membutuhkan keberanian', 'D'),
(1182, 17, 'Saya cenderung spontan', 'I'),
(1183, 17, 'Saya konsisten dalam bekerja', 'S'),
(1184, 17, 'Saya bekerja berdasarkan analisis', 'C'),
(1185, 18, 'Saya merasa puas saat mengalahkan target', 'D'),
(1186, 18, 'Saya menikmati aktivitas sosial', 'I'),
(1187, 18, 'Saya menjaga keharmonisan tim', 'S'),
(1188, 18, 'Saya lebih percaya data daripada intuisi', 'C'),
(1189, 19, 'Saya langsung ke inti masalah', 'D'),
(1190, 19, 'Saya percaya hubungan baik itu penting', 'I'),
(1191, 19, 'Saya jarang menunjukkan emosi berlebihan', 'S'),
(1192, 19, 'Saya berhati-hati dalam mengambil keputusan', 'C'),
(1193, 20, 'Saya cenderung dominan dalam diskusi', 'D'),
(1194, 20, 'Saya lebih mengandalkan komunikasi lisan', 'I'),
(1195, 20, 'Saya lebih suka rutinitas yang jelas', 'S'),
(1196, 20, 'Saya menjaga kualitas kerja', 'C'),
(1197, 21, 'Saya sulit menerima kegagalan', 'D'),
(1198, 21, 'Saya ramah terhadap semua orang', 'I'),
(1199, 21, 'Saya stabil secara emosional', 'S'),
(1200, 21, 'Saya fokus pada akurasi', 'C'),
(1201, 22, 'Saya lebih suka memimpin daripada dipimpin', 'D'),
(1202, 22, 'Saya penuh energi dalam bekerja', 'I'),
(1203, 22, 'Saya setia pada keputusan yang telah dibuat', 'S'),
(1204, 22, 'Saya tidak suka ketidakpastian', 'C'),
(1205, 23, 'Saya yakin dengan kemampuan diri sendiri', 'D'),
(1206, 23, 'Saya suka berbagi cerita', 'I'),
(1207, 23, 'Saya tidak suka perubahan drastis', 'S'),
(1208, 23, 'Saya bekerja secara sistematis', 'C'),
(1209, 24, 'Saya berorientasi pada pencapaian', 'D'),
(1210, 24, 'Saya mudah beradaptasi secara sosial', 'I'),
(1211, 24, 'Saya mengutamakan kebersamaan', 'S'),
(1212, 24, 'Saya menilai segala sesuatu secara objektif', 'C');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','hr','peserta','direksi') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(100) DEFAULT NULL,
  `reset_expired` datetime DEFAULT NULL,
  `status` enum('aktif','nonaktif') DEFAULT 'nonaktif',
  `nik` varchar(30) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `role`, `created_at`, `reset_token`, `reset_expired`, `status`, `nik`) VALUES
(1, 'Kang Admin', 'admin@gmail.com', '$2y$10$GnxZKz8buFSfbtvAdoOA5e6v3hTWwfnQteLpjPfBJgYlLlopp3XLC', 'admin', '2026-02-17 14:18:49', NULL, NULL, 'aktif', NULL),
(64, 'Bu Ratri Tegaswati', 'tegaswati@gmail.com', '$2y$10$H.MGv74hLu0JgKIcb1kAfOaelca6pmh44QIfSJbPrfGD9LlyNxaoy', 'hr', '2026-04-08 12:56:04', NULL, NULL, 'aktif', '43273056010900019'),
(65, 'Ir.Ajie Wibowo Soejono', 'Ajie@gmail.com', '$2y$10$pwa6IbMxNqAgaoaeGA5Hs.35E/UaPTe8rWVuxd6iICTMnosUkyvUO', 'direksi', '2026-04-08 12:57:09', NULL, NULL, 'aktif', '43273056010900018'),
(66, 'Siti Nur Patuh', 'siti@gmail.com', '$2y$10$ikFIuSJoA8Cpu9ASPmatNeaOC3q41os/6Z1jUijYzkNgAUOQvQYba', 'peserta', '2026-04-08 12:58:27', NULL, NULL, 'aktif', '3273056010900002'),
(67, 'Sukma Ida', 'sukma@gmail.com', '$2y$10$PEXNI5xEEkhQ.lD1oqtYHOxJ/lTh4VLJ5WhClfcl8cpevKPzfDSwu', 'peserta', '2026-04-09 04:40:51', NULL, NULL, 'aktif', '43273056010800018'),
(68, 'Budiono Siregar', 'budi@gmail.com', '$2y$10$Y1aL.wCP9vbTX7sZp.n8zO7CRK.OWIdMororoqNTiIyLlSuIZE3.C', 'peserta', '2026-04-09 04:41:46', NULL, NULL, 'aktif', '2334567891011123'),
(69, 'Agus Salim', 'agus@gmail.com', '$2y$10$15RSQkg6XqPSruq9dmq5uur3.vgjRqZHIYtNke/.jA/A7WebEdWHC', 'peserta', '2026-04-09 05:34:46', NULL, NULL, 'aktif', '1234567890223455'),
(70, 'Suryoto', 'suryoto@gmail.com', '$2y$10$5MJH.qgVyalrwSaFEI3N5.Cb2qnp1HiYKnj/WDUU9SRCEQT.u6pza', 'peserta', '2026-04-09 05:44:43', NULL, NULL, 'aktif', '1224567890123455');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `hasil_disc`
--
ALTER TABLE `hasil_disc`
  ADD PRIMARY KEY (`id_hasil`),
  ADD KEY `idx_hasil_jadwal` (`id_jadwal`),
  ADD KEY `idx_hasil_peserta` (`id_peserta`);

--
-- Indexes for table `jadwal_ujian`
--
ALTER TABLE `jadwal_ujian`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `fk_jadwal_user` (`dibuat_oleh`);

--
-- Indexes for table `jawaban_ujian`
--
ALTER TABLE `jawaban_ujian`
  ADD PRIMARY KEY (`id_jawaban`),
  ADD KEY `id_peserta` (`id_peserta`),
  ADD KEY `id_soal` (`id_soal`);

--
-- Indexes for table `log_login`
--
ALTER TABLE `log_login`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `peserta`
--
ALTER TABLE `peserta`
  ADD PRIMARY KEY (`id_peserta`),
  ADD UNIQUE KEY `id_user` (`id_user`);

--
-- Indexes for table `peserta_jadwal`
--
ALTER TABLE `peserta_jadwal`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_peserta_jadwal` (`id_jadwal`,`id_peserta`),
  ADD KEY `id_peserta` (`id_peserta`);

--
-- Indexes for table `rule_pakar`
--
ALTER TABLE `rule_pakar`
  ADD PRIMARY KEY (`id_rule`);

--
-- Indexes for table `soal_disc`
--
ALTER TABLE `soal_disc`
  ADD PRIMARY KEY (`id_soal`),
  ADD UNIQUE KEY `unique_nomor_tipe` (`nomor`,`tipe`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `nik` (`nik`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `hasil_disc`
--
ALTER TABLE `hasil_disc`
  MODIFY `id_hasil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `jadwal_ujian`
--
ALTER TABLE `jadwal_ujian`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `jawaban_ujian`
--
ALTER TABLE `jawaban_ujian`
  MODIFY `id_jawaban` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=673;

--
-- AUTO_INCREMENT for table `log_login`
--
ALTER TABLE `log_login`
  MODIFY `id_log` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=338;

--
-- AUTO_INCREMENT for table `peserta`
--
ALTER TABLE `peserta`
  MODIFY `id_peserta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT for table `peserta_jadwal`
--
ALTER TABLE `peserta_jadwal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `rule_pakar`
--
ALTER TABLE `rule_pakar`
  MODIFY `id_rule` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `soal_disc`
--
ALTER TABLE `soal_disc`
  MODIFY `id_soal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1213;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `hasil_disc`
--
ALTER TABLE `hasil_disc`
  ADD CONSTRAINT `fk_hasil_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_ujian` (`id_jadwal`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_hasil_peserta` FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `jawaban_ujian`
--
ALTER TABLE `jawaban_ujian`
  ADD CONSTRAINT `jawaban_ujian_ibfk_1` FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`) ON DELETE CASCADE,
  ADD CONSTRAINT `jawaban_ujian_ibfk_2` FOREIGN KEY (`id_soal`) REFERENCES `soal_disc` (`id_soal`) ON DELETE CASCADE;

--
-- Constraints for table `log_login`
--
ALTER TABLE `log_login`
  ADD CONSTRAINT `log_login_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `peserta`
--
ALTER TABLE `peserta`
  ADD CONSTRAINT `fk_peserta_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `peserta_jadwal`
--
ALTER TABLE `peserta_jadwal`
  ADD CONSTRAINT `peserta_jadwal_ibfk_1` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_ujian` (`id_jadwal`) ON DELETE CASCADE,
  ADD CONSTRAINT `peserta_jadwal_ibfk_2` FOREIGN KEY (`id_peserta`) REFERENCES `peserta` (`id_peserta`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
