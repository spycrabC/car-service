<?php

require_once __DIR__ . "/../db.php";

header('Content-Type: application/json; charset=utf-8');


try {

    $sql_query = 'SELECT 
                    APPLICATION.PK_APPLICATION, 
                    APPLICATION.DATE, 
                    APPLICATION.DESCRIPTION, 
                    APPLICATION.FK_EMPLYOEE,           
                    APPLICATION.FK_CAR,                
                    APPLICATION.FK_STATUS_APPLICATION,
                    STATUS_APPLICATION.NAME AS STATUS_NAME, 
                    BODYTYPE.NAME AS BODYTYPE_NAME, 
                    MODEL.NAME AS MODEL_NAME, 
                    MARK.NAME AS MARK_NAME, 
                    EMPLYOEE.NAME AS EMPLYOEE_NAME 
                  FROM APPLICATION
                  JOIN STATUS_APPLICATION ON STATUS_APPLICATION.PK_STATUS_APPLICATION = APPLICATION.FK_STATUS_APPLICATION
                  JOIN CAR ON APPLICATION.FK_CAR = CAR.PK_CAR
                  JOIN BODYTYPE ON CAR.FK_BODYTYPE = BODYTYPE.PK_BODYTYPE
                  JOIN MODEL ON CAR.FK_MODEL = MODEL.PK_MODEL
                  JOIN MARK ON MODEL.FK_MARK = MARK.PK_MARK
                  LEFT JOIN EMPLYOEE ON APPLICATION.FK_EMPLYOEE = EMPLYOEE.PK_EMPLOYEE
                  WHERE STATUS_APPLICATION.NAME = "В ожидании"';

    $stmt = $pdo->prepare($sql_query);
    $stmt->execute();
    

    $applications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($applications, JSON_UNESCAPED_UNICODE);
}
catch (\PDOException $e) {

    http_response_code(500);
    echo json_encode(['error' => 'Ошибка SQL-запроса: ' . $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>