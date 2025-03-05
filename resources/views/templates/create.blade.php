@extends('layouts.app')

@section('title', 'Novo Template')

@section('content')
    <h1>Novo Template</h1>
    <form action="{{ route('templates.store') }}" method="POST">
        @csrf
        <div>
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" required>
        </div>
        <div>
            <label for="body">Conteúdo:</label>
            <textarea name="body" id="body" rows="10" required></textarea>
        </div>
        <div>
            <label for="passaportilite">Passaportilite (opcional):</label>
            <input type="text" name="passaportilite" id="passaportilite">
        </div>
        <button type="submit">Salvar Template</button>
    </form>
@endsection

@section('scripts')
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.0/classic/ckeditor.js"></script>
    <script>
        ClassicEditor
            .create( document.querySelector( '#body' ), {
                toolbar: {
                    items: [
                        'heading', '|',
                        'bold', 'italic', 'underline', 'link', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'insertTable', 'mediaEmbed', '|',
                        'undo', 'redo'
                    ]
                }
            } )
            .then( editor => {
                window.editor = editor;
                const toolbarElement = editor.ui.view.toolbar.element;

                // Criação de um botão customizado para inserir placeholders via dropdown
                const dropdownContainer = document.createElement('div');
                dropdownContainer.style.display = 'inline-block';
                dropdownContainer.style.position = 'relative';
                dropdownContainer.style.marginLeft = '10px';

                const dropdownButton = document.createElement('button');
                dropdownButton.type = 'button';
                dropdownButton.textContent = 'Inserir Placeholder';
                dropdownButton.classList.add('ck', 'ck-button');
                dropdownContainer.appendChild(dropdownButton);

                const dropdownMenu = document.createElement('div');
                dropdownMenu.style.display = 'none';
                dropdownMenu.style.position = 'absolute';
                dropdownMenu.style.top = '100%';
                dropdownMenu.style.left = '0';
                dropdownMenu.style.backgroundColor = '#fff';
                dropdownMenu.style.border = '1px solid #ccc';
                dropdownMenu.style.padding = '5px';
                dropdownMenu.style.zIndex = '1000';

                const placeholderOptions = [
                    { label: 'Nome do Signatário', value: '{{nome_signatario}}' },
                    { label: 'Email do Signatário', value: '{{email_signatario}}' }
                ];

                placeholderOptions.forEach(option => {
                    const optionButton = document.createElement('button');
                    optionButton.type = 'button';
                    optionButton.textContent = option.label;
                    optionButton.style.display = 'block';
                    optionButton.style.width = '100%';
                    optionButton.style.textAlign = 'left';
                    optionButton.style.border = 'none';
                    optionButton.style.background = 'none';
                    optionButton.style.padding = '5px';
                    optionButton.addEventListener('click', () => {
                        editor.execute('insertText', { text: option.value });
                        dropdownMenu.style.display = 'none';
                    });
                    dropdownMenu.appendChild(optionButton);
                });

                dropdownContainer.appendChild(dropdownMenu);

                dropdownButton.addEventListener('click', () => {
                    dropdownMenu.style.display = dropdownMenu.style.display === 'none' ? 'block' : 'none';
                });

                document.addEventListener('click', (e) => {
                    if (!dropdownContainer.contains(e.target)) {
                        dropdownMenu.style.display = 'none';
                    }
                });

                toolbarElement.appendChild(dropdownContainer);
            } )
            .catch( error => {
                console.error( error );
            } );
    </script>
@endsection
