<?php

use yii\db\Migration;
use Yii;

/**
 * Sets up core tables for ЖКХ777 platform.
 */
class m231119_130000_setup_service_platform extends Migration
{
    public function safeUp()
    {
        $this->createTable('{{%users}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'full_name' => $this->string(255)->notNull(),
            'username' => $this->string(64)->notNull()->unique(),
            'email' => $this->string(255)->notNull()->unique(),
            'phone' => $this->string(20)->notNull(),
            'password_hash' => $this->string()->notNull(),
            'address' => $this->string(255)->notNull(),
            'role' => "ENUM('user','admin') NOT NULL DEFAULT 'user'",
            'auth_key' => $this->string(32)->notNull(),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->createTable('{{%specialist_profiles}}', [
            'id' => $this->tinyInteger()->unsigned()->notNull()->append('AUTO_INCREMENT PRIMARY KEY'),
            'title' => $this->string(64)->notNull()->unique(),
            'description' => $this->string(255),
        ]);

        $this->batchInsert('{{%specialist_profiles}}', ['title', 'description'], [
            ['Сантехника', 'Работы по водоснабжению и канализации'],
            ['Электрика', 'Электромонтаж и диагностика'],
            ['Мелкий ремонт', 'Ремонт дверей, мебели, окон'],
            ['Другое', 'Прочие бытовые услуги'],
        ]);

        $this->createTable('{{%service_requests}}', [
            'id' => $this->bigPrimaryKey()->unsigned(),
            'user_id' => $this->bigInteger()->unsigned()->notNull(),
            'profile_id' => $this->tinyInteger()->unsigned()->notNull(),
            'title' => $this->string(150)->notNull(),
            'description' => $this->text()->notNull(),
            'status' => "ENUM('new','confirmed','done','cancelled') NOT NULL DEFAULT 'new'",
            'reject_reason' => $this->string(255),
            'created_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->notNull()->defaultExpression('CURRENT_TIMESTAMP')->append('ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_service_requests_user',
            '{{%service_requests}}',
            'user_id',
            '{{%users}}',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk_service_requests_profile',
            '{{%service_requests}}',
            'profile_id',
            '{{%specialist_profiles}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->insertInitialAdmin();
    }

    public function safeDown()
    {
        $this->dropForeignKey('fk_service_requests_profile', '{{%service_requests}}');
        $this->dropForeignKey('fk_service_requests_user', '{{%service_requests}}');
        $this->dropTable('{{%service_requests}}');
        $this->dropTable('{{%specialist_profiles}}');
        $this->dropTable('{{%users}}');
    }

    private function insertInitialAdmin(): void
    {
        $security = Yii::$app->security;
        $this->insert('{{%users}}', [
            'full_name' => 'Администратор Сервиса',
            'username' => 'admin111',
            'email' => 'admin@example.com',
            'phone' => '+7-(000)-000-00-00',
            'password_hash' => $security->generatePasswordHash('admin111'),
            'address' => 'г. Санкт-Петербург, ул. Примерная, д.1',
            'role' => 'admin',
            'auth_key' => $security->generateRandomString(),
        ]);
    }
}

