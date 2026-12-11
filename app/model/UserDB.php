<?php
/*******************************************************************************
 * COMP 3451 Project Phase 4
 * Sophia DiPietro
 * November 21, 2026
 *
 * MySous - Model
 *
 * UserDB.php
 * 
 * The UserDB class provides database access methods for retrieving, creating,
 * and updating user accounts, checking username and email availability,
 * hashing passwords, deleting accounts and related data, and removing unused
 * uploaded images.
 *
 ******************************************************************************/

require_once __DIR__ . '/../../config/Database.php';
require_once __DIR__ . '/User.php';

class UserDB {
    /* Retrieves a user by email and returns null if user does not exist */
    public static function getUserByEmail($email) {
        $db = Database::getDB();

        $query = 'SELECT * FROM users WHERE email = :email';

        $statement = $db->prepare($query);
        $statement->bindValue(':email', $email);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        if ($row === false) {
            return null;
        }

        $user = new User($row['username'],
                         $row['email'],
                         $row['password_hash']);

        $user->setID($row['user_id']);

        return $user;
    }

    /* Adds a user to the DB */
    public static function addUser($username, $email, $password) {
        $db = Database::getDB();

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $query = 'INSERT INTO users (username, email, password_hash)
                  VALUES (:username, :email, :passwordHash)';

        $statement = $db->prepare($query);
        $statement->bindValue(':username', $username);
        $statement->bindValue(':email', $email);
        $statement->bindValue(':passwordHash', $passwordHash);
        $statement->execute();
        $result = $statement->rowCount();
        $statement->closeCursor();

        if ($result === 0) {
            return false;
        }

        return true;
    }

    /* Checks if an account already uses this email */
    public static function emailExists($email) {
        $db = Database::getDB();

        $query = 'SELECT user_id FROM users WHERE email = :email';

        $statement = $db->prepare($query);
        $statement->bindValue(':email', $email);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        if ($row === false) {
            return false;
        }

        return true;
    }

    /* Checks if an account already uses this username */
    public static function usernameExists($username) {
        $db = Database::getDB();

        $query = 'SELECT user_id FROM users WHERE username = :username';

        $statement = $db->prepare($query);
        $statement->bindValue(':username', $username);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        if ($row === false) {
            return false;
        }

        return true;
    }

    /* Retrieves the account belonging to this user ID */
    public static function getUserByID($userID) {
        $db = Database::getDB();

        $query = 'SELECT * FROM users WHERE user_id = :userID';

        $statement = $db->prepare($query);
        $statement->bindValue(':userID', $userID, PDO::PARAM_INT);
        $statement->execute();
        $row = $statement->fetch(PDO::FETCH_ASSOC);
        $statement->closeCursor();

        if ($row === false) {
            return null;
        }

        $user = new User($row['username'],
                         $row['email'],
                         $row['password_hash']);

        $user->setID($row['user_id']);

        return $user;
    }

    /* Checks username availability while excluding the current account */
    public static function usernameInUse($username, $userID) {
        $db = Database::getDB();

        $query = 'SELECT 1 FROM users WHERE username = :username AND user_id <> :user_id';

        $statement = $db->prepare($query);
        $statement->bindValue(':username', $username);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $row = $statement->fetch();
        $statement->closeCursor();

        if ($row === false) {
            return false;
        }

        return true;
    }

    /* Updates account details */
    public static function updateDetails($userID, $username, $email, $expectedHash) {
        $db = Database::getDB();
        $db->beginTransaction();

        try {
            self::lockAccount($db, $userID, $expectedHash);

            $query = 'UPDATE users SET username = :username, email = :email
                      WHERE user_id = :user_id';
            $statement = $db->prepare($query);
            $statement->bindValue(':username', $username);
            $statement->bindValue(':email', $email);
            $statement->bindValue(':user_id', $userID);
            $result = $statement->execute();

            if ($result === false) {
                throw new RuntimeException('Account details update failed.');
            }

            $statement->closeCursor();

            $db->commit();
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /* Updates password only if stored password hash is unchanged */
    public static function updatePassword($userID, $password, $expectedHash) {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $db = Database::getDB();

        $query = 'UPDATE users SET password_hash = :new_hash
                  WHERE user_id = :user_id AND password_hash = :old_hash';
        $statement = $db->prepare($query);
        $statement->bindValue(':new_hash', $passwordHash);
        $statement->bindValue(':user_id', $userID);
        $statement->bindValue(':old_hash', $expectedHash);
        $result = $statement->execute();
        $changed = $statement->rowCount();
        $statement->closeCursor();

        if (!$result || $changed !== 1) {
            throw new RuntimeException('Account changed before password update.');
        }
    }

    /* Deletes an account and its related data */
    public static function deleteAccount($userID, $expectedHash) {
        $db = Database::getDB();
        $db->beginTransaction();
        try {
            self::lockAccount($db, $userID, $expectedHash);

            $query = 'SELECT image_path FROM recipes WHERE user_id = :user_id';

            $statement = $db->prepare($query);
            $statement->bindValue(':user_id', $userID);
            $statement->execute();
            $images = $statement->fetchAll(PDO::FETCH_COLUMN);
            $statement->closeCursor();

            $query = 'DELETE FROM users WHERE user_id = :user_id';

            $statement = $db->prepare($query);
            $statement->bindValue(':user_id', $userID);
            $result = $statement->execute();

            if (!$result) {
                throw new RuntimeException('Account deletion failed.');
            }
            
            $statement->closeCursor();
            $db->commit();

            return $images;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    /* Lock the account row and reject changes made since password verification */
    private static function lockAccount($db, $userID, $expectedHash) {
        $query = 'SELECT password_hash FROM users WHERE user_id = :user_id FOR UPDATE';
        $statement = $db->prepare($query);
        $statement->bindValue(':user_id', $userID);
        $statement->execute();
        $hash = $statement->fetchColumn();
        $statement->closeCursor();

        if (!is_string($hash) || $hash !== $expectedHash) {
            throw new RuntimeException('Account changed before saving.');
        }
    }

    /* Run after commit. Never remove seed images, branding, or shared photos. */
    public static function removeUnusedUploads($imagePaths) {
        $directory = realpath(__DIR__ . '/../../web/resources/images/uploads/recipes');

        if ($directory === false) {
            return;
        }

        foreach (array_unique($imagePaths) as $imagePath) {
            if (!is_string($imagePath)
                || strpos($imagePath, 'resources/images/uploads/recipes/') !== 0) {
                continue;
            }

            $file = realpath(__DIR__ . '/../../web/' . $imagePath);

            if ($file === false || dirname($file) !== $directory || !is_file($file)) {
                continue;
            }

            try {
                $query = 'SELECT 1 FROM recipes WHERE image_path = :image_path LIMIT 1';
                $statement = Database::getDB()->prepare($query);
                $statement->bindValue(':image_path', $imagePath);
                $statement->execute();
                $result = $statement->fetchColumn(); 

                $inUse = true;
                
                if ($result === false) {
                    $inUse = false;
                }

                $statement->closeCursor();

                if (!$inUse && !@unlink($file)) {
                    error_log('Could not remove an unused recipe upload.');
                }
            } catch (Throwable $e) {
                error_log((string) $e);
            }
        }
    }
}