<?php

$sqlDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR
    . 'SQLite' . DIRECTORY_SEPARATOR;


/*
|--------------------------------------------------------------------------
| Load an SQL file into a separate in-memory SQLite database
|--------------------------------------------------------------------------
*/

$loadSqlDatabase = static function (
    string $filePath,
    string $databaseName
): PDO {

    // Make sure the SQL file exists.
    if (!is_file($filePath) || !is_readable($filePath)) {
        throw new RuntimeException(
            "Cannot find or read: " . basename($filePath)
        );
    }

    // Read the SQL file without changing it.
    $sql = file_get_contents($filePath);

    if ($sql === false || trim($sql) === '') {
        throw new RuntimeException(
            "The SQL file is empty or could not be read: "
            . basename($filePath)
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Adjustments for viewallcatg.sql only
    |--------------------------------------------------------------------------
    */

    if ($databaseName === 'viewallcatg') {

        // Its parent category_types table is in another database.
        $sql = preg_replace(
            '/PRAGMA\s+foreign_keys\s*=\s*ON\s*;/i',
            'PRAGMA foreign_keys = OFF;',
            $sql,
            1,
            $foreignKeyChanges
        );

        if ($foreignKeyChanges !== 1) {
            throw new RuntimeException(
                'Could not adjust the foreign key setting.'
            );
        }


        // Allow identical slugs under different main categories.
        $sql = preg_replace(
            '/(slug\s+TEXT\s+NOT\s+NULL)\s+UNIQUE/i',
            '$1',
            $sql,
            1,
            $uniqueChanges
        );

        if ($uniqueChanges !== 1) {
            throw new RuntimeException(
                'Could not adjust the category slug constraint.'
            );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Create the in-memory SQLite connection
    |--------------------------------------------------------------------------
    */

    $database = new PDO('sqlite::memory:');

    $database->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $database->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );


    // Execute the SQL commands in this connection.
    $database->exec($sql);

    return $database;
};


try {

    /*
    |--------------------------------------------------------------------------
    | Load all three separate databases
    |--------------------------------------------------------------------------
    */

    $viewcatgDb = $loadSqlDatabase(
        $sqlDirectory . 'viewcatg.sql',
        'viewcatg'
    );


    $viewallcatgDb = $loadSqlDatabase(
        $sqlDirectory . 'viewallcatg.sql',
        'viewallcatg'
    );


    $themeDb = $loadSqlDatabase(
        $sqlDirectory . 'themeviewcatg.sql',
        'themeviewcatg'
    );


    /*
    |--------------------------------------------------------------------------
    | Get the main categories and themes
    |--------------------------------------------------------------------------
    */

    $categoryTypes = $viewcatgDb->query("
        SELECT *
        FROM category_types
        ORDER BY id ASC
    ")->fetchAll();


    // Keep $categories available for the existing page.
    $categories = $categoryTypes;


    $themes = $themeDb->query("
        SELECT *
        FROM themes
        ORDER BY id ASC
    ")->fetchAll();


} catch (Throwable $e) {

    die(
        "Category Database Error: "
        . htmlspecialchars(
            $e->getMessage(),
            ENT_QUOTES,
            'UTF-8'
        )
    );

}

?>