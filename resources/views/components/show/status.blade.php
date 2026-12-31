<span @class([
        'px-2.5 py-1 text-xs font-medium rounded-xl whitespace-nowrap',
        $backgroundColor,
        $textColor,
    ])
>
    {!! escape_vue($textStatus, false) !!}
</span>
