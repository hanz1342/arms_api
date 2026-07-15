<?php

namespace App\Models;

class RiskMatrix
{
   public $title;
   public $veryLow;
   public $low;
   public $moderate;
   public $high;
   public $veryHigh;
   public $level;

   public function __construct($title = '', $level = 0) {
      $this->title = $title;
      $this->veryLow = 0;
      $this->low = 0;
      $this->moderate = 0;
      $this->high = 0;
      $this->veryHigh = 0;
      $this->level = $level;
   }
}
