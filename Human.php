<?php

class Human {
    public $name;
    public $age;
    public $nationality;
    public $sex;
    public $birthday;

    public function _construct($name, $age, $nationality, $sex, $birthday, $rib) {
        $this->name = $name;
        $this->age = $age;
        $this->nationality = $nationality;
        $this->sex = $sex;
        $this->birthday = $birthday;
    }

    public function parler() {
        return print("Je parle");
    }
}