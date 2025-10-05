<!-- resources/views/media/upload.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Upload Media</title>
</head>
<body>
    <div>
        <h2>Upload Media</h2>

        @if(session('success'))
            <div style="color: green;">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div style="color: red;">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('media.upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div>
                <label for="file">Choose File:</label>
                <input type="file" name="file" id="file" required>
            </div>
            <div>
                <label for="title">Title:</label>
                <input type="text" name="title" id="title" placeholder="Title" required>
            </div>
            <button type="submit">Upload</button>
        </form>
    </div>

    @if(isset($media) && $media->count())
        <h3>Uploaded Media</h3>
        @foreach($media as $item)
            <div>
                <p>{{ $item->title }}</p>
                <img src="{{ asset('storage/' . $item->path) }}" alt="{{ $item->title }}" width="200">
            </div>
        @endforeach
    @endif
</body>
</html>
