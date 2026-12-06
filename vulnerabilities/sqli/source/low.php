<?php

if (isset($_REQUEST['Submit'])) {
    $id = $_REQUEST['id'];

    if (!is_string($id) || !ctype_digit($id)) {
        $html .= '<pre>ID no valido</pre>';
        return;
    }

    switch ($_DVWA['SQLI_DB']) {
        case MYSQL:
            $stmt = mysqli_prepare(
                $GLOBALS["___mysqli_ston"],
                "SELECT first_name, last_name FROM users WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "s", $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $first, $last);

            while (mysqli_stmt_fetch($stmt)) {
                $html .= "<pre>ID: " . htmlspecialchars($id) .
                    "<br />First name: " . htmlspecialchars($first) .
                    "<br />Surname: " . htmlspecialchars($last) .
                    "</pre>";
            }

            mysqli_stmt_close($stmt);
            mysqli_close($GLOBALS["___mysqli_ston"]);
            break;

        case SQLITE:
            global $sqlite_db_connection;

            $stmt = $sqlite_db_connection->prepare(
                "SELECT first_name, last_name FROM users WHERE user_id = :id"
            );

            $stmt->bindValue(':id', $id, SQLITE3_TEXT);
            $results = $stmt->execute();

            while ($row = $results->fetchArray(SQLITE3_ASSOC)) {
                $html .= "<pre>ID: " . htmlspecialchars($id) .
                    "<br />First name: " . htmlspecialchars($row['first_name']) .
                    "<br />Surname: " . htmlspecialchars($row['last_name']) .
                    "</pre>";
            }

            $results->finalize();
            $stmt->close();
            break;
    }
}
?>
