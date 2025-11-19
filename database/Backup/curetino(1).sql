-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2025 at 11:49 AM
-- Server version: 10.4.19-MariaDB-log
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `curetino`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('samco_cache_active_categories', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:14:{i:0;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:4;s:5:\"title\";s:9:\"Aluminium\";s:4:\"slug\";s:9:\"aluminium\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";s:24:\"1747145213_aluminium.png\";s:10:\"created_at\";s:19:\"2025-04-24 12:01:01\";s:10:\"updated_at\";s:19:\"2025-05-13 14:06:53\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:4;s:5:\"title\";s:9:\"Aluminium\";s:4:\"slug\";s:9:\"aluminium\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";s:24:\"1747145213_aluminium.png\";s:10:\"created_at\";s:19:\"2025-04-24 12:01:01\";s:10:\"updated_at\";s:19:\"2025-05-13 14:06:53\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:1;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:5;s:5:\"title\";s:13:\"Bearning Bush\";s:4:\"slug\";s:13:\"bearning-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";s:28:\"1747145340_bearning-bush.png\";s:10:\"created_at\";s:19:\"2025-04-24 13:21:44\";s:10:\"updated_at\";s:19:\"2025-05-13 14:09:00\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:5;s:5:\"title\";s:13:\"Bearning Bush\";s:4:\"slug\";s:13:\"bearning-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";s:28:\"1747145340_bearning-bush.png\";s:10:\"created_at\";s:19:\"2025-04-24 13:21:44\";s:10:\"updated_at\";s:19:\"2025-05-13 14:09:00\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:2;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:6;s:5:\"title\";s:19:\"Bearning Thrust Pad\";s:4:\"slug\";s:19:\"bearning-thrust-pad\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:22:03\";s:10:\"updated_at\";s:19:\"2025-04-24 13:22:03\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:6;s:5:\"title\";s:19:\"Bearning Thrust Pad\";s:4:\"slug\";s:19:\"bearning-thrust-pad\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:22:03\";s:10:\"updated_at\";s:19:\"2025-04-24 13:22:03\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:3;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:7;s:5:\"title\";s:10:\"Bell Crank\";s:4:\"slug\";s:10:\"bell-crank\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:23:18\";s:10:\"updated_at\";s:19:\"2025-04-24 13:23:18\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:7;s:5:\"title\";s:10:\"Bell Crank\";s:4:\"slug\";s:10:\"bell-crank\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:23:18\";s:10:\"updated_at\";s:19:\"2025-04-24 13:23:18\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:4;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:8;s:5:\"title\";s:6:\"Broach\";s:4:\"slug\";s:6:\"broach\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:23:46\";s:10:\"updated_at\";s:19:\"2025-04-24 13:23:46\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:8;s:5:\"title\";s:6:\"Broach\";s:4:\"slug\";s:6:\"broach\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:23:46\";s:10:\"updated_at\";s:19:\"2025-04-24 13:23:46\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:5;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:9;s:5:\"title\";s:17:\"Bush Axel Housing\";s:4:\"slug\";s:17:\"bush-axel-housing\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:23:56\";s:10:\"updated_at\";s:19:\"2025-04-24 13:23:56\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:9;s:5:\"title\";s:17:\"Bush Axel Housing\";s:4:\"slug\";s:17:\"bush-axel-housing\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:23:56\";s:10:\"updated_at\";s:19:\"2025-04-24 13:23:56\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:6;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:10;s:5:\"title\";s:9:\"Cam Block\";s:4:\"slug\";s:9:\"cam-block\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:24:05\";s:10:\"updated_at\";s:19:\"2025-04-24 13:24:05\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:10;s:5:\"title\";s:9:\"Cam Block\";s:4:\"slug\";s:9:\"cam-block\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:24:05\";s:10:\"updated_at\";s:19:\"2025-04-24 13:24:05\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:7;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:11;s:5:\"title\";s:17:\"Earthmover Bushes\";s:4:\"slug\";s:17:\"earthmover-bushes\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:24:13\";s:10:\"updated_at\";s:19:\"2025-04-24 13:24:13\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:11;s:5:\"title\";s:17:\"Earthmover Bushes\";s:4:\"slug\";s:17:\"earthmover-bushes\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:24:13\";s:10:\"updated_at\";s:19:\"2025-04-24 13:24:13\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:8;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:12;s:5:\"title\";s:11:\"Engine Bush\";s:4:\"slug\";s:11:\"engine-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:24:35\";s:10:\"updated_at\";s:19:\"2025-04-24 13:24:35\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:12;s:5:\"title\";s:11:\"Engine Bush\";s:4:\"slug\";s:11:\"engine-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:24:35\";s:10:\"updated_at\";s:19:\"2025-04-24 13:24:35\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:9;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:13;s:5:\"title\";s:16:\"Gun Metal Bushes\";s:4:\"slug\";s:16:\"gun-metal-bushes\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:08\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:08\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:13;s:5:\"title\";s:16:\"Gun Metal Bushes\";s:4:\"slug\";s:16:\"gun-metal-bushes\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:08\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:08\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:10;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:14;s:5:\"title\";s:13:\"King Pin Bush\";s:4:\"slug\";s:13:\"king-pin-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:17\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:17\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:14;s:5:\"title\";s:13:\"King Pin Bush\";s:4:\"slug\";s:13:\"king-pin-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:17\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:17\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:11;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:15;s:5:\"title\";s:11:\"Spring Bush\";s:4:\"slug\";s:11:\"spring-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:26\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:26\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:15;s:5:\"title\";s:11:\"Spring Bush\";s:4:\"slug\";s:11:\"spring-bush\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:26\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:26\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:12;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:16;s:5:\"title\";s:18:\"Submersible Bushes\";s:4:\"slug\";s:18:\"submersible-bushes\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:34\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:34\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:16;s:5:\"title\";s:18:\"Submersible Bushes\";s:4:\"slug\";s:18:\"submersible-bushes\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:34\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:34\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}i:13;O:19:\"App\\Models\\Category\":30:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:8:{s:2:\"id\";i:17;s:5:\"title\";s:13:\"Thrust Washer\";s:4:\"slug\";s:13:\"thrust-washer\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:43\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:43\";s:6:\"status\";i:1;}s:11:\"\0*\0original\";a:8:{s:2:\"id\";i:17;s:5:\"title\";s:13:\"Thrust Washer\";s:4:\"slug\";s:13:\"thrust-washer\";s:11:\"description\";s:141:\"This product is used in the market for its ease of use. Due to high demand, professionals manufacture this product in various specifications.\";s:6:\"banner\";N;s:10:\"created_at\";s:19:\"2025-04-24 13:25:43\";s:10:\"updated_at\";s:19:\"2025-04-24 13:25:43\";s:6:\"status\";i:1;}s:10:\"\0*\0changes\";a:0:{}s:8:\"\0*\0casts\";a:2:{s:10:\"created_at\";s:8:\"datetime\";s:10:\"updated_at\";s:8:\"datetime\";}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:0:{}s:10:\"\0*\0guarded\";a:0:{}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1755537313),
('samco_cache_samcoadmin@gmail.com|127.0.0.1', 'i:1;', 1745478641),
('samco_cache_samcoadmin@gmail.com|127.0.0.1:timer', 'i:1745478641;', 1745478641),
('samco_cache_shubhamsharma715@gmail.com|127.0.0.1', 'i:1;', 1748237008),
('samco_cache_shubhamsharma715@gmail.com|127.0.0.1:timer', 'i:1748237008;', 1748237008);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_08_18_075151_add_employee_fields_to_users_table', 2),
(5, '2025_08_18_140821_create_salary_slips_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `salary_slips`
--

CREATE TABLE `salary_slips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `salary_date` date NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `salary_slips`
--

INSERT INTO `salary_slips` (`id`, `user_id`, `salary_date`, `file_path`, `created_at`, `updated_at`) VALUES
(1, 12, '2025-07-01', 'uploads/salary_slips/salary_slip_12_2025_08_1755585245.pdf', '2025-08-19 01:04:05', '2025-08-19 01:04:05'),
(2, 71, '2025-08-01', 'uploads/salary_slips/salary_slip_71_2025_08_1755585546.pdf', '2025-08-19 01:09:06', '2025-08-19 01:09:06'),
(3, 71, '2025-07-01', 'uploads/salary_slips/salary_slip_71_2025_08_1755586380.pdf', '2025-08-19 01:23:00', '2025-08-19 01:23:00'),
(4, 12, '2025-03-01', 'uploads/salary_slips/salary_slip_12_2025_08_1755587270.pdf', '2025-08-19 01:37:50', '2025-08-19 01:37:50'),
(5, 49, '2025-04-01', 'uploads/salary_slips/salary_slip_49_2025_08_1755589971.pdf', '2025-08-19 02:22:51', '2025-08-19 02:22:51'),
(6, 7, '2024-05-01', 'uploads/salary_slips/salary_slip_7_2025_08_1755593857.pdf', '2025-08-19 03:27:37', '2025-08-19 03:27:37'),
(7, 49, '2025-07-01', 'uploads/salary_slips/salary_slip_49_2025_08_1755593992.pdf', '2025-08-19 03:29:52', '2025-08-19 03:29:52'),
(8, 49, '2025-05-01', 'uploads/salary_slips/2025/5/salary_slip_49_1755612538.pdf', '2025-08-19 08:38:58', '2025-08-19 08:38:58'),
(9, 71, '2025-08-01', 'uploads/salary_slips/2025/8/salary_slip_71_1755673012.pdf', '2025-08-20 01:26:52', '2025-08-20 01:26:52'),
(10, 71, '2025-05-01', 'uploads/salary_slips/2025/5/salary_slip_71_1755673060.pdf', '2025-08-20 01:27:40', '2025-08-20 01:27:40'),
(11, 71, '2023-08-01', 'uploads/salary_slips/2023/8/salary_slip_71_1755693187.pdf', '2025-08-20 07:03:07', '2025-08-20 07:03:07');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('WTmCM4FEc29BnjJQVkPDW2N97MSSe87YtDEESw9R', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:142.0) Gecko/20100101 Firefox/142.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiRHFKMHNYU2JkenZKTmxxMGR0OFJka2N0N0RhSkVJQU83Mm1rdGxUOCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDk6Imh0dHA6Ly9sb2NhbGhvc3QvY3VyZXRpbm8vcHVibGljL2VtcGxveWVlcy9jcmVhdGUiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6NDoiYXV0aCI7YToxOntzOjIxOiJwYXNzd29yZF9jb25maXJtZWRfYXQiO2k6MTc1NTk0MjQ1Mzt9fQ==', 1755942471);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `employee_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `branch_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_type` tinyint(4) NOT NULL DEFAULT 2,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` int(11) DEFAULT 2,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `employee_id`, `name`, `email`, `phone_number`, `address`, `branch_code`, `branch_location`, `user_type`, `status`, `profile_picture`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, NULL, 'curetino', 'admin@gmail.com', NULL, NULL, NULL, NULL, 2, 1, 'uploads/users/1755597329.png', NULL, '$2y$12$WgHGf0MgcU84/X4TxFIPEuP6yzi8lA8jDGmCFgEheCfeK3ScrsJfC', 1, NULL, '2025-04-22 08:03:51', '2025-08-19 04:25:29'),
(7, '100201', 'Vinit Sharma', 'd3logicsindia@gmail.com', '7417417412', 'test', 'test', 'test', 1, 1, 'uploads/users/1755508790.png', NULL, '$2y$12$hKY3KX8PmR9NfSFqIfr1cOt3KGu9fE1W57rVxJx8h44fRWugOBALW', 2, NULL, '2025-08-18 03:49:50', '2025-08-18 03:49:50'),
(9, '1002010', 'Vinit Sharma', 'd3logicsindi2a@gmail.com', '7417417412', 'test', 'test', 'test', 1, 1, 'uploads/users/1755508790.png', NULL, '$2y$12$hKY3KX8PmR9NfSFqIfr1cOt3KGu9fE1W57rVxJx8h44fRWugOBALW', 2, NULL, '2025-08-18 03:49:50', '2025-08-18 03:49:50'),
(12, '1002011', 'Amit Kumar', 'amit.kumar@example.com', '7908123456', '123 Main Street', 'B001', 'Mumbai', 1, 1, 'uploads/users/1755508791.png', NULL, '$2y$12$VQ6KZxYvIsKrloGG5h3D5ehhdY.C3SPZmAG6iYMvZy7.Ln5O2fgG6', 2, NULL, '2025-08-18 03:52:12', '2025-08-18 03:52:12'),
(13, '1002012', 'Rajesh Kumar', 'rajesh.kumar@example.com', '8501234567', '456 Oak Avenue', 'B002', 'Delhi', 1, 1, 'uploads/users/1755508792.png', NULL, '$2y$12$Q4dCQqLQpnK7nNVhw2JwAuSgXYV4aA02gXY8T0PpbjbR2yx58zndG', 2, NULL, '2025-08-18 03:55:14', '2025-08-18 03:55:14'),
(14, '1002013', 'Priya Verma', 'priya.verma@example.com', '9601234567', '789 Pine Road', 'B003', 'Bangalore', 1, 1, 'uploads/users/1755508793.png', NULL, '$2y$12$ZtW.vr6Q0iXf7qzxl5HYl0k9OgBGs4YlK1IN44XnZ0gktt8zvU74u', 2, NULL, '2025-08-18 03:58:16', '2025-08-18 03:58:16'),
(15, '1002014', 'Suresh Reddy', 'suresh.reddy@example.com', '7401234567', '101 Maple Lane', 'B004', 'Hyderabad', 1, 1, 'uploads/users/1755508794.png', NULL, '$2y$12$iw1QH2xeJSZXWQK8ioWc.f.F2Wo4tKzGR82C7dttcahfqT9YcHZlm', 2, NULL, '2025-08-18 04:01:18', '2025-08-18 04:01:18'),
(16, '1002015', 'Neha Gupta', 'neha.gupta@example.com', '8201234567', '202 Birch Boulevard', 'B005', 'Chennai', 1, 1, 'uploads/users/1755508795.png', NULL, '$2y$12$VZCdu6X63n9xd8Jz7w8hhXv8Vg3qme1Askk5GLdzzG5gS95p9iKFu', 2, NULL, '2025-08-18 04:04:20', '2025-08-18 04:04:20'),
(17, '1002016', 'Anjali Singh', 'anjali.singh@example.com', '8901234567', '303 Cedar Crescent', 'B006', 'Kolkata', 1, 1, 'uploads/users/1755508796.png', NULL, '$2y$12$h3klLeGbD29lDqzj9ZRewOXz1h5U7bFgYOgtzT0W6MK1Wok8mQ6km', 2, NULL, '2025-08-18 04:07:22', '2025-08-18 04:07:22'),
(18, '1002017', 'Kiran Patel', 'kiran.patel@example.com', '7101234567', '404 Elm Drive', 'B007', 'Pune', 1, 1, 'uploads/users/1755508797.png', NULL, '$2y$12$5Y8WbxO2wW4MkxGFtDdMRd57EAsrw38ik9krzTGejUmh4XDo/4/4u', 2, NULL, '2025-08-18 04:10:24', '2025-08-18 04:10:24'),
(19, '1002018', 'Shivani Verma', 'shivani.verma@example.com', '6901234567', '505 Ash Lane', 'B008', 'Ahmedabad', 1, 1, 'uploads/users/1755508798.png', NULL, '$2y$12$R7XX.tYHpQkFwA3GmA.x9ATfL9L24zFg6W8vN21Iit7wvZXpKpM6C', 2, NULL, '2025-08-18 04:13:26', '2025-08-18 04:13:26'),
(20, '1002019', 'Deepak Sharma', 'deepak.sharma@example.com', '7109876543', '606 Pinehill Road', 'B009', 'Jaipur', 1, 1, 'uploads/users/1755508799.png', NULL, '$2y$12$w3JnK8keX6cIFCdNTJlJNkWxVoRju2EOvfgbkY92w6hrmXq8PVA5C', 2, NULL, '2025-08-18 04:16:28', '2025-08-18 04:16:28'),
(21, '1002020', 'Ravi Kumar', 'ravi.kumar@example.com', '9301234567', '707 Cedar Street', 'B010', 'Lucknow', 1, 1, 'uploads/users/1755508800.png', NULL, '$2y$12$Q6VZ7PA3VV3oHZgUpK6DdX1Vh3gRYH5yK0.3xkATlx.Tne8sT5lF9', 2, NULL, '2025-08-18 04:19:30', '2025-08-18 04:19:30'),
(22, '1002021', 'Manish Pandey', 'manish.pandey@example.com', '9001234567', '808 Redwood Road', 'B011', 'Surat', 1, 1, 'uploads/users/1755508801.png', NULL, '$2y$12$CjS3KHs6U14AhZW5lCjzwZhyQI9c8MOLsB2FL0pu40sbOLlJOnT7s', 2, NULL, '2025-08-18 04:22:32', '2025-08-18 04:22:32'),
(23, '1002022', 'Pooja Mehta', 'pooja.mehta@example.com', '9501234567', '909 Palm Street', 'B012', 'Kochi', 1, 1, 'uploads/users/1755508802.png', NULL, '$2y$12$0JvMfuIjjU8hC0yUV5H1To4gks5mLhFZ6QOkl8JhbOC.xvlj2V5zm', 2, NULL, '2025-08-18 04:25:34', '2025-08-18 04:25:34'),
(24, '1002023', 'Sonali Thakur', 'sonali.thakur@example.com', '9609876543', '101 Pinewood Lane', 'B013', 'Indore', 1, 1, 'uploads/users/1755508803.png', NULL, '$2y$12$ExH8m4eUuDqzZHKkN4tHZs3xgYsYYi5Jntz2ymKKzqOklFjD70Mbi', 2, NULL, '2025-08-18 04:28:36', '2025-08-18 04:28:36'),
(25, '1002024', 'Vikas Agarwal', 'vikas.agarwal@example.com', '8709876543', '202 Birch Road', 'B014', 'Vadodara', 1, 1, 'uploads/users/1755508804.png', NULL, '$2y$12$92Y39KP9M8HBCwmDWKh6DuXFAos9Te7NyNjlk5JSTjxoHh8XpNdvq', 2, NULL, '2025-08-18 04:31:38', '2025-08-18 04:31:38'),
(26, '1002025', 'Rajeev Dubey', 'rajeeve.dubey@example.com', '7801234567', '303 Mango Street', 'B015', 'Agra', 1, 1, 'uploads/users/1755508805.png', NULL, '$2y$12$rtPJGJrtRtdVhYZdPlhmt6fn7znwqS0cX9h1mv6eLJ7uZW4Zdo0bi', 2, NULL, '2025-08-18 04:34:40', '2025-08-18 04:34:40'),
(27, '1002026', 'Alok Yadav', 'alok.yadav@example.com', '9608765432', '404 Silver Street', 'B016', 'Noida', 1, 1, 'uploads/users/1755508806.png', NULL, '$2y$12$95lTy7V6v9j5J9cHj7Ewl9pBe7UOniE2Yt7aDgu0q2yY8Zj77WVSO', 2, NULL, '2025-08-18 04:37:42', '2025-08-18 04:37:42'),
(28, '1002027', 'Ruchi Patel', 'ruchi.patel@example.com', '9108765432', '505 Oak Valley', 'B017', 'Bhubaneswar', 1, 1, 'uploads/users/1755508807.png', NULL, '$2y$12$wGb3Guz9fKnK8qGfg7jZtqa7Y8Xu5aJh7Y2.p5Lw/rrnLqfZlK7ia', 2, NULL, '2025-08-18 04:40:44', '2025-08-18 04:40:44'),
(29, '1002028', 'Harshita Mehra', 'harshita.mehra@example.com', '8208765432', '606 Sunrise Boulevard', 'B018', 'Faridabad', 1, 1, 'uploads/users/1755508808.png', NULL, '$2y$12$MhQzYX.z9Jt6gsdXsz2Z.JyNz9C1TdfqOXkpn5z3dAGP7e8/7fJjm', 2, NULL, '2025-08-18 04:43:46', '2025-08-18 04:43:46'),
(30, '1002029', 'Pankaj Soni', 'pankaj.soni@example.com', '8308765432', '707 Cloud Avenue', 'B019', 'Nagpur', 1, 1, 'uploads/users/1755508809.png', NULL, '$2y$12$FZFTthkjOwghdOFJX7lv2zz/1v9NftOGkPtM9X7qZ3Z5u8whq7q0z', 2, NULL, '2025-08-18 04:46:48', '2025-08-18 04:46:48'),
(31, '1002030', 'Ankur Gupta', 'ankur.gupta@example.com', '8508765432', '808 Bluebird Lane', 'B020', 'Coimbatore', 1, 1, 'uploads/users/1755508810.png', NULL, '$2y$12$0KTlVOFzKwql2Se42oiB8kqN4hyvcfMi4qacSYlt9kO1YkLZcZFlu', 2, NULL, '2025-08-18 04:49:50', '2025-08-18 04:49:50'),
(32, '1002031', 'Sumit Mehta', 'sumit.mehta@example.com', '9208765432', '909 Greenfield Road', 'B021', 'Vishakhapatnam', 1, 1, 'uploads/users/1755508811.png', NULL, '$2y$12$Kb67s7T7c02Lzn9HZ2Uo3bd7dWytUb2lLCW1VGeHK0rfsgNVs9sqK', 2, NULL, '2025-08-18 04:52:52', '2025-08-18 04:52:52'),
(33, '1002032', 'Seema Rani', 'seema.rani@example.com', '9408765432', '101 Falcon Street', 'B022', 'Gurugram', 1, 1, 'uploads/users/1755508812.png', NULL, '$2y$12$OjN9R7r2dT60fAd5OPwPItF5jlZoy5cBh0VK5WESFcQ9Qn2H2I.H2', 2, NULL, '2025-08-18 04:55:54', '2025-08-18 04:55:54'),
(34, '1002033', 'Nisha Sharma', 'nisha.sharma@example.com', '7508765432', '202 Sunflower Road', 'B023', 'Chandigarh', 1, 1, 'uploads/users/1755508813.png', NULL, '$2y$12$LfHnH16J7F5uwFxL10sCfh/lH7r7HFlAZlMwQ.Erp7c.Zpy5BdvnO', 2, NULL, '2025-08-18 04:58:56', '2025-08-18 06:24:27'),
(35, '1002034', 'Shivendra Pandit', 'shivendra.pandit@example.com', '9605678912', '303 Sunset Street', 'B024', 'Raipur', 1, 1, 'uploads/users/1755508814.png', NULL, '$2y$12$GnRgPYuvO4TnbD2UM7NG/ln5YOA7yJfKk0k0S7P6BzazXTozovZoS', 2, NULL, '2025-08-18 05:01:58', '2025-08-18 05:01:58'),
(37, '1002035', 'Vishal Agarwal', 'vishal.agarwal@example.com', '8208765433', '707 Moonlight Street', 'B025', 'Srinagar', 1, 1, 'uploads/users/1755508815.png', NULL, '$2y$12$E0jU6fP2LO60Ekkk9rGixk6IFDbXvV0oh8PYpm0CMEpQtZOnfg8fO', 2, NULL, '2025-08-18 05:05:00', '2025-08-18 05:05:00'),
(38, '1002036', 'Arvind Yadav', 'arvind.yadav@example.com', '7408765432', '808 Morning Star Lane', 'B026', 'Jodhpur', 1, 1, 'uploads/users/1755508816.png', NULL, '$2y$12$5FpQW5g.kxwLg0vbWJ56mgnfY2j4cz2j7FmcjJOKHjjsuXfP7bHZy', 2, NULL, '2025-08-18 05:08:02', '2025-08-18 05:08:02'),
(39, '1002037', 'Ritika Sharma', 'ritika.sharma@example.com', '8207654321', '909 Rosewood Road', 'B027', 'Amritsar', 1, 1, 'uploads/users/1755508817.png', NULL, '$2y$12$Pq8EXo92FhYBZFFczRsmYhBa.YDQaUGDAkpZiWr.06YV/NvGvU4VS', 2, NULL, '2025-08-18 05:11:04', '2025-08-18 05:11:04'),
(40, '1002038', 'Vandana Deshmukh', 'vandana.deshmukh@example.com', '9308765432', '101 Crystal Avenue', 'B028', 'Kochi', 1, 1, 'uploads/users/1755508818.png', NULL, '$2y$12$ZtJ6Y5qzFfTeUnWxN/M2Q.9ysLB6AB6hl.7Y0QUB3xHtZ7l4MEowO', 2, NULL, '2025-08-18 05:14:06', '2025-08-18 05:14:06'),
(41, '1002039', 'Madhavi Iyer', 'madhavi.iyer@example.com', '9207654321', '303 Sunrise Avenue', 'B029', 'Patna', 1, 1, 'uploads/users/1755508819.png', NULL, '$2y$12$HcP9cb4zBrQmjWzKQ0X8oFzlbNdBdm2iJpXBMOyEdn4WrNJg0.0ak0', 2, NULL, '2025-08-18 05:17:08', '2025-08-18 05:17:08'),
(42, '1002040', 'Nikhil Kumar', 'nikhil.kumar@example.com', '8307654321', '707 Lakeside Road', 'B030', 'Bhopal', 1, 1, 'uploads/users/1755508820.png', NULL, '$2y$12$gKc1PbgDTeqA9JlAzGp4CTo5eTIuDNOI1onZj0POzPlJRVlVz7MP2', 2, NULL, '2025-08-18 05:20:10', '2025-08-18 05:20:10'),
(43, '1002041', 'Suman Verma', 'suman.verma@example.com', '8407654321', '808 Golden Gate', 'B031', 'Gurugram', 1, 1, 'uploads/users/1755508821.png', NULL, '$2y$12$QCeDg0arSFLVOnqYUlPhmSKyUp9FE63TOjLph3RfYNQy4vsZuF7y/', 2, NULL, '2025-08-18 05:23:12', '2025-08-18 05:23:12'),
(44, '1002042', 'Arun Patel', 'arun.patel@example.com', '8507654321', '909 Sapphire Street', 'B032', 'Chandigarh', 1, 1, 'uploads/users/1755508822.png', NULL, '$2y$12$JlXQwTsb.YO8Xz8jE7iL2D35os6g7yA2Q2w9aWf1JHVrfs7T9YJt6', 2, NULL, '2025-08-18 05:26:14', '2025-08-18 05:26:14'),
(45, '1002043', 'Sandeep Joshi', 'sandeep.joshi@example.com', '9607654321', '101 Mountain View', 'B033', 'Surat', 1, 1, 'uploads/users/1755508823.png', NULL, '$2y$12$2r1BcHLy3y1WqFrFTWg0PqaZs5FfGlGrrJ0ijPz21D4hxF7YnPftS', 2, NULL, '2025-08-18 05:29:16', '2025-08-18 05:29:16'),
(46, '1002044', 'Deepika Singh', 'deepika.singh@example.com', '9807654321', '303 Pine Tree Avenue', 'B034', 'Delhi', 1, 1, 'uploads/users/1755508824.png', NULL, '$2y$12$OYRaHwi2kpFvctKEXxV9a58cMhWqpPBoS5G7hxKpZr5i.kDQ9uOB2', 2, NULL, '2025-08-18 05:32:18', '2025-08-18 05:32:18'),
(47, '1002045', 'Priya Sood', 'priya.sood@example.com', '9907654321', '404 Maple Road', 'B035', 'Patiala', 1, 1, 'uploads/users/1755508825.png', NULL, '$2y$12$hd5ZmX2MwDjB9b2.A.YSiIevF5yBKnqdFdMHMlGvh7UtIu7rUrG1G', 2, NULL, '2025-08-18 05:35:20', '2025-08-18 05:35:20'),
(48, '1002046', 'Pooja Yadav', 'pooja.yadav@example.com', '8807654321', '505 Ashoka Street', 'B036', 'Nagpur', 1, 1, 'uploads/users/1755508826.png', NULL, '$2y$12$cz8x60.cV8p5ebK1vE1Tn9OhfQ5ZaBpc8bxCjOls9ZaY6w9htRxPy', 2, NULL, '2025-08-18 05:38:22', '2025-08-18 05:38:22'),
(49, '1002047', 'Anjali Gupta', 'anjali.gupta@example.com', '8907654321', '606 Golden Valley', 'B037', 'Vadodara', 1, 1, 'uploads/users/1755508827.png', NULL, '$2y$12$5tyg8V0HGwr7gTPA34Od1JlR2Zg1CUsFYq0v4UfoeHqPjmNKH7BKm', 2, NULL, '2025-08-18 05:41:24', '2025-08-18 05:41:24'),
(50, '1002048', 'Kiran Kumari', 'kiran.kumari@example.com', '8007654321', '707 Riverstone Road', 'B038', 'Chennai', 1, 1, 'uploads/users/1755508828.png', NULL, '$2y$12$HZ0IQx7ON4uTYr5mocUjV0n9R5E5q4TVx7GpyTEmadK7Z8OpzXQ82', 2, NULL, '2025-08-18 05:44:26', '2025-08-18 05:44:26'),
(51, '1002049', 'Kunal Joshi', 'kunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(52, '1002050', 'AKunal Joshi', 'Akunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(53, '1002051', 'cdAKunal Joshi', 'cdAkubfgnal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(54, '1002052', 'cdAKunal Joshi', 'cdAkufbgnal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(55, '1002053', 'cdAKunal Joshi', 'cdAkntunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(56, '1002054', 'cdAKunal Joshi', 'cdAkubgfnal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(57, '1002055', 'cdAKunal Joshi', 'cdAkbgunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(58, '1002056', 'cdAKunal Joshi', 'cdAkrtunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(59, '1002057', 'cdAKunal Joshi', 'cdAkuertnal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(60, '1002058', 'cdAKunal Joshi', 'cdAkuernal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(61, '1002059', 'cdAKunal Joshi', 'cdertkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(62, '1002060', 'cdAKunal Joshi', 'cdevernal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(63, '1002061', 'cdAKunal Joshi', 'cdzveAkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(64, '1002050', 'cdAKunal Joshi', 'cdervAkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(65, '1002062', 'cdAKunal Joshi', 'cdrrtAkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(66, '1002050', 'cdAKunal Joshi', 'cdbrAkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(67, '1002062', 'cdAKunal Joshi', 'cdreAkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 1, 'uploads/users/1755508829.png', NULL, '$2y$12$CfbN6K5nMBPz7WqkXU2KgmNrA1E5Ac3mjftzZ33aZbwDQhdOqTysC', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 05:47:28'),
(68, '1002063', 'cdAKunal Joshi', 'cdwerAkunal.joshi@example.com', '9108765432', '808 Crystal Lake', 'B039', 'Bangalore', 1, 0, 'users/profiles/1755526013_63687', NULL, '$2y$12$bikzY2tGzJX21t1ARWCr7.4F8XSaYhRvGXdLVOkLwFwtTKHTp/jdy', 2, NULL, '2025-08-18 05:47:28', '2025-08-18 08:36:53'),
(71, '10011778', 'Shubham Sharma', 'shubhamsharma715@gmail.com', '7896541230', 'test shubham 715', 'JAI-1003', 'Pratap Nagar', 1, 1, 'uploads/users/1755585493.png', NULL, '$2y$12$LpGh9uru/HkQb2oHgRZZX.NQ3eeyAtsryDsjYuJcGPElJBLfAvY.y', 2, NULL, '2025-08-19 01:08:13', '2025-08-20 04:13:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `salary_slips`
--
ALTER TABLE `salary_slips`
  ADD PRIMARY KEY (`id`),
  ADD KEY `salary_slips_user_id_index` (`user_id`),
  ADD KEY `salary_slips_salary_date_index` (`salary_date`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `salary_slips`
--
ALTER TABLE `salary_slips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `salary_slips`
--
ALTER TABLE `salary_slips`
  ADD CONSTRAINT `salary_slips_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
