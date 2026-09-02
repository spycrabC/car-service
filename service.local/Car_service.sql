-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Хост: MySQL-8.4:3306
-- Время создания: Июн 17 2026 г., 22:33
-- Версия сервера: 8.4.7
-- Версия PHP: 8.5.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- База данных: `Car service`
--

-- --------------------------------------------------------

--
-- Структура таблицы `APPLICATION`
--

CREATE TABLE `APPLICATION` (
  `PK_APPLICATION` int NOT NULL,
  `DATE` datetime DEFAULT NULL,
  `DESCRIPTION` varchar(255) DEFAULT NULL,
  `FK_EMPLYOEE` int DEFAULT NULL,
  `FK_CAR` int DEFAULT NULL,
  `FK_STATUS_APPLICATION` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `APPLICATION`
--

INSERT INTO `APPLICATION` (`PK_APPLICATION`, `DATE`, `DESCRIPTION`, `FK_EMPLYOEE`, `FK_CAR`, `FK_STATUS_APPLICATION`) VALUES
(1, '2026-05-29 19:37:52', 'Здравствуйте. Автомобиль не запускается', NULL, 1, 2),
(2, '2026-05-29 19:41:54', 'Замена масла', NULL, 2, 2),
(3, '2026-05-29 19:43:00', '123', NULL, 3, 2);

-- --------------------------------------------------------

--
-- Структура таблицы `BODYTYPE`
--

CREATE TABLE `BODYTYPE` (
  `PK_BODYTYPE` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `BODYTYPE`
--

INSERT INTO `BODYTYPE` (`PK_BODYTYPE`, `NAME`) VALUES
(1, 'хэтчбек');

-- --------------------------------------------------------

--
-- Структура таблицы `BOX`
--

CREATE TABLE `BOX` (
  `PK_BOX` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL,
  `FK_STATUS_BOX` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `BOX`
--

INSERT INTO `BOX` (`PK_BOX`, `NAME`, `FK_STATUS_BOX`) VALUES
(1, 'Большой бокс', 1);

-- --------------------------------------------------------

--
-- Структура таблицы `CAR`
--

CREATE TABLE `CAR` (
  `PK_CAR` int NOT NULL,
  `FK_CLIENT` int DEFAULT NULL,
  `FK_MODEL` int DEFAULT NULL,
  `FK_BODYTYPE` int DEFAULT NULL,
  `YEAR_RELEASE` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `CAR`
--

INSERT INTO `CAR` (`PK_CAR`, `FK_CLIENT`, `FK_MODEL`, `FK_BODYTYPE`, `YEAR_RELEASE`) VALUES
(1, 1, 1, 1, NULL),
(2, 2, 1, 1, '2012'),
(3, 3, 2, 1, '2222');

-- --------------------------------------------------------

--
-- Структура таблицы `CATEGORY_SERVICE`
--

CREATE TABLE `CATEGORY_SERVICE` (
  `PK_CATEGORY_SERVICE` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `CATEGORY_SERVICE`
--

INSERT INTO `CATEGORY_SERVICE` (`PK_CATEGORY_SERVICE`, `NAME`) VALUES
(1, 'Специфические поломки'),
(2, 'Регулярное ТО'),
(3, 'Ремонт ходовой части и тормозов'),
(4, 'Ремонт двигателя');

-- --------------------------------------------------------

--
-- Структура таблицы `CLIENT`
--

CREATE TABLE `CLIENT` (
  `PK_CLIENT` int NOT NULL,
  `SURNAME` varchar(55) DEFAULT NULL,
  `NAME` varchar(55) DEFAULT NULL,
  `PATRONYMIC` varchar(55) DEFAULT NULL,
  `PHONE` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `CLIENT`
--

INSERT INTO `CLIENT` (`PK_CLIENT`, `SURNAME`, `NAME`, `PATRONYMIC`, `PHONE`) VALUES
(1, 'Евсеев', 'Макар', 'Сергеевич', '89012656254'),
(2, 'Евсеев', 'Макар', 'Сергеевич', '89012656254'),
(3, '123', '123', '123', '123');

-- --------------------------------------------------------

--
-- Структура таблицы `CONTRACT`
--

CREATE TABLE `CONTRACT` (
  `PK_CONTRACT` int NOT NULL,
  `SUM_REPAIR` int DEFAULT NULL,
  `FK_BOX` int DEFAULT NULL,
  `FK_APPLICATION` int DEFAULT NULL,
  `FK_EMPLYOEE` int DEFAULT NULL,
  `START_DATE` date DEFAULT NULL,
  `END_DATE` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `CONTRACT`
--

INSERT INTO `CONTRACT` (`PK_CONTRACT`, `SUM_REPAIR`, `FK_BOX`, `FK_APPLICATION`, `FK_EMPLYOEE`, `START_DATE`, `END_DATE`) VALUES
(1, 1000, 1, 1, 1, '2026-06-01', '2026-06-02');

--
-- Триггеры `CONTRACT`
--
DELIMITER $$
CREATE TRIGGER `contract_trigger` AFTER UPDATE ON `CONTRACT` FOR EACH ROW IF NEW.END_DATE IS NOT NULL AND OLD.END_DATE IS NULL THEN
    UPDATE BOX 
    SET FK_STATUS_BOX = (SELECT PK_STATUS_BOX FROM STATUS_BOX WHERE NAME = 'Свободен')
    WHERE PK_BOX = NEW.FK_BOX;
END IF
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Структура таблицы `EMPLYOEE`
--

CREATE TABLE `EMPLYOEE` (
  `PK_EMPLOYEE` int NOT NULL,
  `SURNAME` varchar(55) DEFAULT NULL,
  `NAME` varchar(55) DEFAULT NULL,
  `PATRONYMIC` varchar(55) DEFAULT NULL,
  `LOGIN` varchar(255) DEFAULT NULL,
  `PASSWORD` varchar(255) DEFAULT NULL,
  `FK_POST` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `EMPLYOEE`
--

INSERT INTO `EMPLYOEE` (`PK_EMPLOYEE`, `SURNAME`, `NAME`, `PATRONYMIC`, `LOGIN`, `PASSWORD`, `FK_POST`) VALUES
(1, 'Иванов', 'Иван', 'Иванович', 'login', '$2y$12$8SKwvHwFm0o65VFZpS2qtuXOKXt0LfohvLRjUshFi3DKWFMcxMSvG', 1),
(2, 'Евсеев', 'Макар', 'Сергеевич', '123', '$2y$12$Xov89bXzlad1MIXvdksvBunCQfipknDqHGTO5SYlcf2OIMcD6NwVq', 2),
(3, 'Борисов', 'Максим', 'Андреевич', 'maxim', '$2y$12$5Rt3ZuhyXmMrB3.p1uFccu35lQ859ziNeJcZ4qYaIBfiqBnM3Bd.y', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `MARK`
--

CREATE TABLE `MARK` (
  `PK_MARK` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `MARK`
--

INSERT INTO `MARK` (`PK_MARK`, `NAME`) VALUES
(1, 'BMW'),
(2, 'Lada');

-- --------------------------------------------------------

--
-- Структура таблицы `MATERIAL`
--

CREATE TABLE `MATERIAL` (
  `PK_MATERIAL` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL,
  `COUNT` int DEFAULT NULL,
  `PRICE` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `MODEL`
--

CREATE TABLE `MODEL` (
  `PK_MODEL` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL,
  `FK_MARK` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `MODEL`
--

INSERT INTO `MODEL` (`PK_MODEL`, `NAME`, `FK_MARK`) VALUES
(1, 'Priora', 2),
(2, 'Samara', 2);

-- --------------------------------------------------------

--
-- Структура таблицы `POST`
--

CREATE TABLE `POST` (
  `PK_POST` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `POST`
--

INSERT INTO `POST` (`PK_POST`, `NAME`) VALUES
(1, 'Администратор'),
(2, 'Диспетчер'),
(3, NULL);

-- --------------------------------------------------------

--
-- Структура таблицы `SERVICE`
--

CREATE TABLE `SERVICE` (
  `PK_SERVICE` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL,
  `DESCRIPTION` varchar(255) DEFAULT NULL,
  `FK_CATEGORY_SERVICE` int DEFAULT NULL,
  `PRICE` int DEFAULT NULL,
  `IMAGE_PATH` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `SERVICE`
--

INSERT INTO `SERVICE` (`PK_SERVICE`, `NAME`, `DESCRIPTION`, `FK_CATEGORY_SERVICE`, `PRICE`, `IMAGE_PATH`) VALUES
(1, 'Лазер Хоумлендера', 'Сшиваем левую и правую половинки машины аргоном. Перекупы с толщиномером ничего не заметят.', 1, 50000, 'image\\homelender.jpg'),
(2, 'Замена моторного масла', 'Замена моторного масла и фильтра. Продлевает жизнь мотора и защищает от износа.', 2, 2000, 'image\\maslo.jpg'),
(3, 'Капитальный ремонт ДВС', 'Полное восстановление ресурса мотора: устранение масложора, замена поршневой группы и прокладок.', 4, 25000, 'image\\motor.jpg'),
(4, 'Замена тормозных колодок:', 'Замена изношенных колодок на новые. Гарантия вашей безопасности и уверенного торможения.', 2, 5000, 'image\\kolodka.jpg'),
(5, 'Замена ремня/цепи ГРМ', 'Плановая замена элементов привода ГРМ. Защищает двигатель от критических поломок и обрыва.', 2, 30000, 'image\\GRM.jpg'),
(13, '123', '123', 3, 123, '123');

-- --------------------------------------------------------

--
-- Структура таблицы `SERVICE_PROVIDED`
--

CREATE TABLE `SERVICE_PROVIDED` (
  `PK_SERVICE_PROVIDED` int NOT NULL,
  `FK_SERVICE` int DEFAULT NULL,
  `FK_CONTRACT` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Структура таблицы `STATUS_APPLICATION`
--

CREATE TABLE `STATUS_APPLICATION` (
  `PK_STATUS_APPLICATION` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `STATUS_APPLICATION`
--

INSERT INTO `STATUS_APPLICATION` (`PK_STATUS_APPLICATION`, `NAME`) VALUES
(1, 'В ожидании'),
(2, 'Принято'),
(3, 'Отклонено');

-- --------------------------------------------------------

--
-- Структура таблицы `STATUS_BOX`
--

CREATE TABLE `STATUS_BOX` (
  `PK_STATUS_BOX` int NOT NULL,
  `NAME` varchar(55) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Дамп данных таблицы `STATUS_BOX`
--

INSERT INTO `STATUS_BOX` (`PK_STATUS_BOX`, `NAME`) VALUES
(1, 'Свободен'),
(2, 'Занят');

-- --------------------------------------------------------

--
-- Структура таблицы `USES_MATERIAL`
--

CREATE TABLE `USES_MATERIAL` (
  `PK_USES_MATERIAL` int NOT NULL,
  `FK_MATERIAL` int DEFAULT NULL,
  `COUNT` int DEFAULT NULL,
  `FK_CONTRACT` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Индексы сохранённых таблиц
--

--
-- Индексы таблицы `APPLICATION`
--
ALTER TABLE `APPLICATION`
  ADD PRIMARY KEY (`PK_APPLICATION`),
  ADD KEY `FK_EMPLYOEE` (`FK_EMPLYOEE`),
  ADD KEY `FK_STATUS_APPLICATION` (`FK_STATUS_APPLICATION`),
  ADD KEY `application_ibfk_2` (`FK_CAR`);

--
-- Индексы таблицы `BODYTYPE`
--
ALTER TABLE `BODYTYPE`
  ADD PRIMARY KEY (`PK_BODYTYPE`);

--
-- Индексы таблицы `BOX`
--
ALTER TABLE `BOX`
  ADD PRIMARY KEY (`PK_BOX`),
  ADD KEY `FK_STATUS_BOX` (`FK_STATUS_BOX`);

--
-- Индексы таблицы `CAR`
--
ALTER TABLE `CAR`
  ADD PRIMARY KEY (`PK_CAR`),
  ADD KEY `FK_CLIENT` (`FK_CLIENT`),
  ADD KEY `FK_MODEL` (`FK_MODEL`),
  ADD KEY `FK_BODYTYPE` (`FK_BODYTYPE`);

--
-- Индексы таблицы `CATEGORY_SERVICE`
--
ALTER TABLE `CATEGORY_SERVICE`
  ADD PRIMARY KEY (`PK_CATEGORY_SERVICE`);

--
-- Индексы таблицы `CLIENT`
--
ALTER TABLE `CLIENT`
  ADD PRIMARY KEY (`PK_CLIENT`);

--
-- Индексы таблицы `CONTRACT`
--
ALTER TABLE `CONTRACT`
  ADD PRIMARY KEY (`PK_CONTRACT`),
  ADD KEY `FK_BOX` (`FK_BOX`),
  ADD KEY `FK_APPLICATION` (`FK_APPLICATION`),
  ADD KEY `FK_EMPLYOEE` (`FK_EMPLYOEE`);

--
-- Индексы таблицы `EMPLYOEE`
--
ALTER TABLE `EMPLYOEE`
  ADD PRIMARY KEY (`PK_EMPLOYEE`),
  ADD KEY `FK_POST` (`FK_POST`);

--
-- Индексы таблицы `MARK`
--
ALTER TABLE `MARK`
  ADD PRIMARY KEY (`PK_MARK`);

--
-- Индексы таблицы `MATERIAL`
--
ALTER TABLE `MATERIAL`
  ADD PRIMARY KEY (`PK_MATERIAL`);

--
-- Индексы таблицы `MODEL`
--
ALTER TABLE `MODEL`
  ADD PRIMARY KEY (`PK_MODEL`),
  ADD KEY `FK_MARK` (`FK_MARK`);

--
-- Индексы таблицы `POST`
--
ALTER TABLE `POST`
  ADD PRIMARY KEY (`PK_POST`);

--
-- Индексы таблицы `SERVICE`
--
ALTER TABLE `SERVICE`
  ADD PRIMARY KEY (`PK_SERVICE`),
  ADD KEY `FK_CATEGORY_SERVICE` (`FK_CATEGORY_SERVICE`);

--
-- Индексы таблицы `SERVICE_PROVIDED`
--
ALTER TABLE `SERVICE_PROVIDED`
  ADD PRIMARY KEY (`PK_SERVICE_PROVIDED`),
  ADD KEY `FK_SERVICE` (`FK_SERVICE`),
  ADD KEY `FK_CONTRACT` (`FK_CONTRACT`);

--
-- Индексы таблицы `STATUS_APPLICATION`
--
ALTER TABLE `STATUS_APPLICATION`
  ADD PRIMARY KEY (`PK_STATUS_APPLICATION`);

--
-- Индексы таблицы `STATUS_BOX`
--
ALTER TABLE `STATUS_BOX`
  ADD PRIMARY KEY (`PK_STATUS_BOX`);

--
-- Индексы таблицы `USES_MATERIAL`
--
ALTER TABLE `USES_MATERIAL`
  ADD PRIMARY KEY (`PK_USES_MATERIAL`),
  ADD KEY `FK_MATERIAL` (`FK_MATERIAL`),
  ADD KEY `FK_CONTRACT` (`FK_CONTRACT`);

--
-- AUTO_INCREMENT для сохранённых таблиц
--

--
-- AUTO_INCREMENT для таблицы `APPLICATION`
--
ALTER TABLE `APPLICATION`
  MODIFY `PK_APPLICATION` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `BODYTYPE`
--
ALTER TABLE `BODYTYPE`
  MODIFY `PK_BODYTYPE` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `BOX`
--
ALTER TABLE `BOX`
  MODIFY `PK_BOX` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `CAR`
--
ALTER TABLE `CAR`
  MODIFY `PK_CAR` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `CATEGORY_SERVICE`
--
ALTER TABLE `CATEGORY_SERVICE`
  MODIFY `PK_CATEGORY_SERVICE` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT для таблицы `CLIENT`
--
ALTER TABLE `CLIENT`
  MODIFY `PK_CLIENT` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `CONTRACT`
--
ALTER TABLE `CONTRACT`
  MODIFY `PK_CONTRACT` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT для таблицы `EMPLYOEE`
--
ALTER TABLE `EMPLYOEE`
  MODIFY `PK_EMPLOYEE` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `MARK`
--
ALTER TABLE `MARK`
  MODIFY `PK_MARK` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `MATERIAL`
--
ALTER TABLE `MATERIAL`
  MODIFY `PK_MATERIAL` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `MODEL`
--
ALTER TABLE `MODEL`
  MODIFY `PK_MODEL` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `POST`
--
ALTER TABLE `POST`
  MODIFY `PK_POST` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `SERVICE`
--
ALTER TABLE `SERVICE`
  MODIFY `PK_SERVICE` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT для таблицы `SERVICE_PROVIDED`
--
ALTER TABLE `SERVICE_PROVIDED`
  MODIFY `PK_SERVICE_PROVIDED` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT для таблицы `STATUS_APPLICATION`
--
ALTER TABLE `STATUS_APPLICATION`
  MODIFY `PK_STATUS_APPLICATION` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT для таблицы `STATUS_BOX`
--
ALTER TABLE `STATUS_BOX`
  MODIFY `PK_STATUS_BOX` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT для таблицы `USES_MATERIAL`
--
ALTER TABLE `USES_MATERIAL`
  MODIFY `PK_USES_MATERIAL` int NOT NULL AUTO_INCREMENT;

--
-- Ограничения внешнего ключа сохраненных таблиц
--

--
-- Ограничения внешнего ключа таблицы `APPLICATION`
--
ALTER TABLE `APPLICATION`
  ADD CONSTRAINT `application_ibfk_1` FOREIGN KEY (`FK_EMPLYOEE`) REFERENCES `EMPLYOEE` (`PK_EMPLOYEE`),
  ADD CONSTRAINT `application_ibfk_2` FOREIGN KEY (`FK_CAR`) REFERENCES `CAR` (`PK_CAR`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  ADD CONSTRAINT `application_ibfk_3` FOREIGN KEY (`FK_STATUS_APPLICATION`) REFERENCES `STATUS_APPLICATION` (`PK_STATUS_APPLICATION`);

--
-- Ограничения внешнего ключа таблицы `BOX`
--
ALTER TABLE `BOX`
  ADD CONSTRAINT `box_ibfk_1` FOREIGN KEY (`FK_STATUS_BOX`) REFERENCES `STATUS_BOX` (`PK_STATUS_BOX`);

--
-- Ограничения внешнего ключа таблицы `CAR`
--
ALTER TABLE `CAR`
  ADD CONSTRAINT `car_ibfk_1` FOREIGN KEY (`FK_CLIENT`) REFERENCES `CLIENT` (`PK_CLIENT`),
  ADD CONSTRAINT `car_ibfk_2` FOREIGN KEY (`FK_MODEL`) REFERENCES `MODEL` (`PK_MODEL`),
  ADD CONSTRAINT `car_ibfk_3` FOREIGN KEY (`FK_BODYTYPE`) REFERENCES `BODYTYPE` (`PK_BODYTYPE`);

--
-- Ограничения внешнего ключа таблицы `CONTRACT`
--
ALTER TABLE `CONTRACT`
  ADD CONSTRAINT `contract_ibfk_1` FOREIGN KEY (`FK_BOX`) REFERENCES `BOX` (`PK_BOX`),
  ADD CONSTRAINT `contract_ibfk_2` FOREIGN KEY (`FK_APPLICATION`) REFERENCES `APPLICATION` (`PK_APPLICATION`),
  ADD CONSTRAINT `contract_ibfk_3` FOREIGN KEY (`FK_EMPLYOEE`) REFERENCES `EMPLYOEE` (`PK_EMPLOYEE`);

--
-- Ограничения внешнего ключа таблицы `EMPLYOEE`
--
ALTER TABLE `EMPLYOEE`
  ADD CONSTRAINT `emplyoee_ibfk_1` FOREIGN KEY (`FK_POST`) REFERENCES `POST` (`PK_POST`);

--
-- Ограничения внешнего ключа таблицы `MODEL`
--
ALTER TABLE `MODEL`
  ADD CONSTRAINT `model_ibfk_1` FOREIGN KEY (`FK_MARK`) REFERENCES `Mark` (`PK_MARK`) ON DELETE CASCADE;

--
-- Ограничения внешнего ключа таблицы `SERVICE`
--
ALTER TABLE `SERVICE`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`FK_CATEGORY_SERVICE`) REFERENCES `CATEGORY_SERVICE` (`PK_CATEGORY_SERVICE`);

--
-- Ограничения внешнего ключа таблицы `SERVICE_PROVIDED`
--
ALTER TABLE `SERVICE_PROVIDED`
  ADD CONSTRAINT `service_provided_ibfk_1` FOREIGN KEY (`FK_SERVICE`) REFERENCES `SERVICE` (`PK_SERVICE`),
  ADD CONSTRAINT `service_provided_ibfk_2` FOREIGN KEY (`FK_CONTRACT`) REFERENCES `CONTRACT` (`PK_CONTRACT`);

--
-- Ограничения внешнего ключа таблицы `USES_MATERIAL`
--
ALTER TABLE `USES_MATERIAL`
  ADD CONSTRAINT `uses_material_ibfk_1` FOREIGN KEY (`FK_MATERIAL`) REFERENCES `MATERIAL` (`PK_MATERIAL`),
  ADD CONSTRAINT `uses_material_ibfk_2` FOREIGN KEY (`FK_CONTRACT`) REFERENCES `CONTRACT` (`PK_CONTRACT`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
