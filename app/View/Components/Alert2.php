<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Alert2 extends Component
{
    public $class;
    /**
     * Create a new component instance.
     */
    public function __construct($type = 'error1')
    {
       switch ($type) {
         case 'error1':

         $class = 'text-blue-800  bg-blue-50 dark:bg-gray-800 dark:text-blue-400 dark:border-blue-800';
         // $bgColor = 'bg-red-50';
         // $borderColor = 'border-red-300';
         // $textColor = 'text-red-800';
         // $svgColor = 'fill-red-800';
         break;
        
         case 'error2':

         $class = 'text-green-800  bg-green-50 dark:bg-gray-800 dark:text-green-400 dark:border-green-800';
         // $bgColor = 'bg-yellow-50';
         // $borderColor = 'border-yellow-300';
         // $textColor = 'text-yellow-800';
         // $svgColor = 'fill-yellow-800';
         break;
    
         case 'error3':
         $class = 'text-red-800  bg-red-50 dark:bg-gray-800 dark:text-red-400 dark:border-red-800';
         // $bgColor = 'bg-green-50';
         // $borderColor = 'border-green-300';
         // $textColor = 'text-green-800';
         // $svgColor = 'fill-green-800';
         break;
    
         case 'error4':
         $class =   'text-yellow-800  bg-yellow-50 dark:bg-gray-800 dark:text-yellow-400 dark:border-yellow -800';
           // $bgColor = 'bg-blue-50';
           // $borderColor = 'border-blue-300';
           // $textColor = 'text-blue-800';
           // $svgColor = 'fill-blue-800';
         break;

         }
        $this->class = $class;
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.alert2');
    }
}
