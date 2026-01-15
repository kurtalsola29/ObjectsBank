<?php

class Account {
    private $accNum;
    private $accType;
    private $balance;

    public function __construct($accNum, $accType, $balance) {
        $this->accNum = $accNum;
        $this->accType = $accType;
        $this->balance = $balance;
    }

    public function getAccNum() {
        return $this->accNum;
    }

    public function getAccType() {
        return $this->accType;
    }

    public function getBalance() {
        return $this->balance;
    }
}