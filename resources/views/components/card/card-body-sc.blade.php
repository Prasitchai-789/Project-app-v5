@props(['title','titleLeft' =>'','titleRight' => '', 'value','valueLeft'=>'','valueRight'=>'', 'icon', 'bgColor' => 'bg-white', 'borderColor' => 'border-blue-500','unit','textColor' => 'default','bar' => '70'])

<div class="card">
    <div class="card-body">
        <div class="mb-2">
            <span class="flex items-center text-{{$textColor}}-600 float-end">
                <span class="text-xl {{$icon}}"></span>
            </span>
            <h5 class="text-lg font-medium text-gray-700 truncate font-anuphan">{{$title}}</h5>
        </div>

        <div class="mb-1">
            <h2 class="text-3xl font-bold  text-center text-{{$textColor}}-600">{{$value}}
                <span class="text-sm font-anuphan"> {{$unit}}</span>
            </h2>
        </div>

        <div class="flex items-center justify-between mb-4">
            <div class="mx-6 text-center">
                <p class="text-xl  font-bold text-{{$textColor}}-900"><span class="text-sm font-anuphan">{{$valueLeft}}</span></p>
                <p class="text-sm text-default-500 font-anuphan">{{$titleLeft}}</p>
            </div>
            <div class="w-[1px] h-8 bg-default-400"></div>
            <div class="mx-6 text-center">
                <p class="text-xl  font-bold text-{{$textColor}}-900"><span class="text-sm font-anuphan"> {{$valueRight}} </span></p>
                <p class="text-sm text-default-500 font-anuphan">{{$titleRight}}</p>
            </div>
        </div>

        <div class="flex w-full h-1.5 bg-default-200 rounded-full overflow-hidden shadow-sm">
            <div class="flex flex-col justify-center overflow-hidden rounded-full bg-{{$textColor}}" role="progressbar"
                aria-valuenow="{{ $bar }}" aria-valuemin="0" aria-valuemax="100"
                style="width: {{ $bar }}%;">
            </div>
        </div>
    </div>
    <!--end card body-->
</div>
