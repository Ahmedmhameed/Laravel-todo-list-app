{{--
Dialog panel (G55): the box of every dialog. It says it is a modal dialog, takes its name from
the heading with the id "<dialog>-heading" (the header component writes that id), and leaves the
focus to resources/js/dialog.js. Escape is stopped here, so it closes only the dialog that has
the focus. `open` is the Alpine expression that shows the dialog, `close` the one that hides it.
--}}
@props(['dialog', 'open', 'close'])

<div data-dialog="{{ $dialog }}" role="dialog" aria-modal="true" aria-labelledby="{{ $dialog }}-heading" tabindex="-1"
    x-data="modalDialog" x-effect="followDialog(Boolean({{ $open }}))" x-on:keydown.window="trapTab($event)"
    x-on:keydown.escape.stop="{{ $close }}" {{ $attributes }}>
    {{ $slot }}
</div>
