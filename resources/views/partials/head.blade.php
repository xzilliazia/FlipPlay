<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="flipplay-api-base-url" content="{{ config('app.api_base_url') }}">
<script>
    (() => {
        try {
            const savedTheme = localStorage.getItem('flipplay-theme');
            document.documentElement.classList.toggle('dark', savedTheme ? savedTheme === 'dark' : true);
        } catch (error) {
            console.error('Could not read the FlipPlay theme preference.', error);
            document.documentElement.classList.toggle('dark', window.matchMedia('(prefers-color-scheme: dark)').matches);
        }
    })();
</script>
<link rel="stylesheet" href="/css/output.css">
