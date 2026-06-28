@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcShFGV-kmuuMoVSUi5SxXoGJ-2u3oYJjGR3IQ&s"
                alt="MetaMini"
                style="height: 60px; object-fit: contain; margin-bottom: 8px;">

            <br />
            {{ $slot }}
        </a>
    </td>
</tr>