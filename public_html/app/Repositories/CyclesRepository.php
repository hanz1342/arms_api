<?php

namespace App\Repositories;

use DateTime;
use App\Repositories\BaseRepository;
use Illuminate\Support\Facades\DB;

/**
 * Class DirectorateRepository.
 */
class CyclesRepository extends BaseRepository
{
   protected $table = 'cycles';

   public function create($data) {
      $foundCycle = DB::table($this->table)->where('name', trim($data['name']))->where('year', $data['year'])->first();

      if ($foundCycle) {
         return ['error' => 'MESSAGE.EXIST'];
      }
      
      $cyclesOfTheYear = DB::table($this->table)->where('year', $data['year'])->get();

      foreach($cyclesOfTheYear as $cycleOfTheYear) {
        $existcycleStart = (new DateTime($cycleOfTheYear->cycle_start))->format('Y-m');
        $existcycleEnd = (new DateTime($cycleOfTheYear->cycle_end))->format('Y-m');
        
        $cycleStart = (new DateTime($data['cycle_start']))->format('Y-m');
        $cycleEnd = (new DateTime($data['cycle_end']))->format('Y-m');
        
        $isOverlap = ($cycleStart > $existcycleStart && $cycleStart < $existcycleEnd) || ($cycleEnd > $existcycleStart && $cycleEnd < $existcycleEnd);
        
         $months = json_decode($cycleOfTheYear->months);
         $diff = array_intersect(json_decode($data['months']), $months);

        //  if (!empty($diff)) {
        if ($isOverlap) {
            return ['error' => 'MONTH.EXIST', 'months' => $data['months'], 'year' => $data['year'], 'cycle' => $cycleOfTheYear->name];
         }
      }

      DB::table($this->table)->insert($data);

      return ['message' => 'SUCCESS'];
   }

   public function update($data, $id) {
       $foundCycle = DB::table($this->table)
      ->where('name', trim($data['name']))
      ->where('year', $data['year'])
      ->where('id', '<>', $id)
      ->first();

      if ($foundCycle) {
         return ['error' => 'MESSAGE.EXIST'];
      }

      $cyclesOfTheYear = DB::table($this->table)->where('year', $data['year'])->where('id', '<>', $id)->get();

      foreach($cyclesOfTheYear as $cycleOfTheYear) {
        $existcycleStart = (new DateTime($cycleOfTheYear->cycle_start))->format('Y-m');
        $existcycleEnd = (new DateTime($cycleOfTheYear->cycle_end))->format('Y-m');
        
        $cycleStart = (new DateTime($data['cycle_start']))->format('Y-m');
        $cycleEnd = (new DateTime($data['cycle_end']))->format('Y-m');
        
        $isOverlap = ($cycleStart > $existcycleStart && $cycleStart < $existcycleEnd) || ($cycleEnd > $existcycleStart && $cycleEnd < $existcycleEnd);
        

        $months = json_decode($cycleOfTheYear->months);
         
        $diff = array_intersect(json_decode($data['months']), $months);

        // if (!empty($diff)) {
        if ($isOverlap) {
            return ['error' => 'MONTH.EXIST', 'months' => $data['months'], 'year' => $data['year'], 'cycle' => $cycleOfTheYear->name];
        }
      }

      DB::table($this->table)->where('id', $id)->update($data);

      return ['message' => 'SUCCESS'];
   }

   public function destroy($id) {
      $cycle = DB::table($this->table)->where('id', $id)->first();

      if ($cycle) {
         $risk = DB::table('rms_risk_register')
         ->where('Quarter', $cycle->name)
         ->where('FiscalYear', $cycle->year)
         ->first();

         if ($risk) {
            return ['error' => 'RECORD.LINKED'];
         }
      }

      DB::table($this->table)->where('id', $id)->delete();

      return ['message' => 'SUCCESS'];
   }
}
