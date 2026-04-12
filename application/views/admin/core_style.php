<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<!-- Material Icons -->
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

<!-- Tailwind -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>

<!-- Tailwind Config -->
<script>
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                primary: "#3d665f",
                "primary-dim": "#315a53",
                "primary-container": "#bfebe2",

                surface: "#f8faf9",
                "surface-container": "#e9efee",
                "surface-container-low": "#f0f4f3",
                "surface-container-lowest": "#ffffff",

                secondary: "#57615f",
                outline: "#727d7c",
                "outline-variant": "#a9b4b3",

                error: "#9f403d",
                "error-container": "#fe8983",

                "on-surface": "#2a3434",
                "on-primary": "#dcfff7",
                "on-primary-container": "#305952"
            },
            fontFamily: {
                headline: ["Manrope"],
                body: ["Inter"],
                label: ["Inter"]
            },
            borderRadius: {
                xl: "0.75rem",
                full: "9999px"
            }
        }
    }
}
</script>

<!-- Icon Style -->
<style>
.material-symbols-outlined {
    font-variation-settings: 
        'FILL' 0, 
        'wght' 400, 
        'GRAD' 0, 
        'opsz' 24;
}
</style>