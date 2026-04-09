-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307:3307
-- Generation Time: Apr 09, 2026 at 02:12 PM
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
-- Database: `book_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `publication_year` int(11) NOT NULL,
  `publisher` varchar(20) NOT NULL,
  `isbn` varchar(20) NOT NULL,
  `price` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `genre`, `publication_year`, `publisher`, `isbn`, `price`) VALUES
(1, 'The Song Fire', 'George R. R. Martin', 'Fantasy', 1996, 'Bantam Books', '9780345535528', 9.99),
(2, 'The Hobbit', 'J.R.R.', 'Fantasy', 1937, 'George Allen', '9780007525492', 22.50),
(3, '1984', 'George Orwell', 'Dystopian', 1949, 'Secker & Warburg', '9780451524935', 12.99),
(4, 'The Catcher in the Rye', 'J.D. Salinger', 'Fiction', 1951, 'Little, Brown', '9780316769488', 10.50),
(7, 'Jenard', 'Jenard', 'Jenard', 2312321, 'Jena', '21313413', 1223.00),
(8, 'Jenard', 'Jenard', 'Jenard', 21312, 'Jenard', 'q2312234`', 342.00),
(10, 'sdfs', 'sdfs', 'asdas', 21312, 'asdasda', '122131--123-12-1231-', 1231.43),
(12, 'Jenard', 'fdsgd', 'rseg', 2342, 'ererge', '345464', 231.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','staff') NOT NULL DEFAULT 'staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `role`, `created_at`) VALUES
(4, 'admin', '$2y$10$QnWc9w2Pe5ofzVfQaFVr.uuIkMnbZk6Y9ul3nb5huCcs/zesWxx1i', 'System Admin', 'admin', '2026-03-04 09:16:39'),
(5, 'Caelum', '$2y$10$XFilmrB8ebQJ9TBFdxPrdeiRXTIfWTXET5lZznVIwQjEySr7i59.i', 'Caelum Forseti', 'staff', '2026-03-04 09:21:48'),
(6, 'Jay Dee', '$2y$10$K9aLp7TyEiA/CuVNmz4NCOhjbhObvJqBDVHnzDSrmrxX/eCMBKIVa', 'John Doe', 'staff', '2026-03-04 09:22:57'),
(8, 'jenard', '$2y$10$AaShEpyLMdV7UkwaEtFYluVKrVom3KdB.snDt/u6YFYzLYSjkD39W', 'jenard', 'staff', '2026-03-18 07:07:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `isbn` (`isbn`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
