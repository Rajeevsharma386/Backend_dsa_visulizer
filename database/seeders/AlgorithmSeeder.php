<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AlgorithmSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['slug'=>'bubble-sort','name'=>'Bubble Sort','category'=>'Sorting','description'=>'Repeatedly compare adjacent values and swap them when out of order.','time_complexity'=>'O(n²)','space_complexity'=>'O(1)'],
            ['slug'=>'linear-search','name'=>'Linear Search','category'=>'Searching','description'=>'Check each item in sequence until the target is found.','time_complexity'=>'O(n)','space_complexity'=>'O(1)'],
            ['slug'=>'binary-search','name'=>'Binary Search','category'=>'Searching','description'=>'Repeatedly halve a sorted search range to find a target.','time_complexity'=>'O(log n)','space_complexity'=>'O(1)'],
            ['slug'=>'binary-search-tree','name'=>'Binary Search Tree','category'=>'Trees','description'=>'Store values in ordered nodes with smaller values to the left and larger values to the right.','time_complexity'=>'O(log n) average','space_complexity'=>'O(n)'],
            ['slug'=>'breadth-first-search','name'=>'Breadth-First Search','category'=>'Graphs','description'=>'Visit graph nodes level by level using a queue.','time_complexity'=>'O(V + E)','space_complexity'=>'O(V)'],
            ['slug'=>'depth-first-search','name'=>'Depth-First Search','category'=>'Graphs','description'=>'Explore a path deeply before backtracking.','time_complexity'=>'O(V + E)','space_complexity'=>'O(V)'],
            ['slug'=>'dijkstra','name'=>"Dijkstra's Algorithm",'category'=>'Graphs','description'=>'Find shortest paths in a graph with non-negative edge weights.','time_complexity'=>'O((V + E) log V)','space_complexity'=>'O(V)'],
            ['slug'=>'selection-sort','name'=>'Selection Sort','category'=>'Sorting','description'=>'Repeatedly select the smallest remaining value.','time_complexity'=>'O(n²)','space_complexity'=>'O(1)'],
            ['slug'=>'insertion-sort','name'=>'Insertion Sort','category'=>'Sorting','description'=>'Insert each value into its correct position in the sorted portion.','time_complexity'=>'O(n²)','space_complexity'=>'O(1)'],
            ['slug'=>'merge-sort','name'=>'Merge Sort','category'=>'Sorting','description'=>'Divide the list into halves, sort them and merge them.','time_complexity'=>'O(n log n)','space_complexity'=>'O(n)'],
            ['slug'=>'quick-sort','name'=>'Quick Sort','category'=>'Sorting','description'=>'Partition around a pivot and sort each partition.','time_complexity'=>'O(n log n) average','space_complexity'=>'O(log n) average'],
            ['slug'=>'heap-sort','name'=>'Heap Sort','category'=>'Sorting','description'=>'Use a heap to repeatedly extract the next ordered value.','time_complexity'=>'O(n log n)','space_complexity'=>'O(1)'],
        ];
        foreach ($items as $item) {
            DB::table('algorithms')->updateOrInsert(['slug' => $item['slug']], $item + ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
