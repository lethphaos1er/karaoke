<template>
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-4">Karaoke 🎤</h1>

        <div v-if="songs && songs.length">
            <div 
                v-for="(song, index) in songs" 
                :key="index"
                class="mb-4 p-4 border rounded"
            >
                <p class="font-semibold">
                    {{ song.artist }} - {{ song.title }}
                </p>

                <a 
                    v-if="song.youtube_url"
                    :href="song.youtube_url"
                    target="_blank"
                    class="text-blue-500 underline"
                >
                    Voir la vidéo
                </a>

                <p v-else class="text-red-500">
                    Pas de vidéo trouvée
                </p>
            </div>
        </div>

        <div v-else>
            <p>Aucune chanson générée</p>
        </div>
    </div>
</template>

<script setup>
defineProps({
    songs: Array,
    filters: Object,
});
</script>