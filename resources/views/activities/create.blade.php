<x-layout>

    <form method="POST" action="{{ route('activities.store') }}">
        @csrf
        
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Título</label>
            <input name="title" type="text" class="form-control" id="exampleFormControlInput1">
        </div>
        <div class="mb-3">
            <label for="exampleFormControlTextarea1" class="form-label">Descripción</label>
            <textarea name="description" class="form-control" id="exampleFormControlTextarea1" rows="3"></textarea>
        </div>
        <div class="mb-3">
            <label for="exampleFormControlInput1" class="form-label">Lugar</label>
            <input name="location" type="text" class="form-control" id="exampleFormControlInput1">
        </div>
        <div class="mb-3">
            <label>Fecha
                <input type="datetime-local" name="starts_at">
            </label> <br>
        </div>
        <div class="mb-3">
            <label for="customRange2" class="form-label">Plazas</label>
            <input name="capacity" type="range" class="form-range" min="0" max="50" id="customRange2">
        </div>

        <div class="mb-3">
            <label>Categoría
                <select name="category_id" class="form-select" id="inlineFormSelectPref">
                    <option selected>Elejir categoria...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
        </div>
        <input type="submit" class="btn btn-primary"></input>
    </form>
    
</x-layout>