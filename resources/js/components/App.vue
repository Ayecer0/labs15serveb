<template>
    <div v-if="article" class="alert alert-primary alert-dismissible position-fixed top-0 end-0 m-3 shadow" style="z-index: 1080;" role="alert">
        Добавлена новая статья
        <strong><a :href="`/articles/${article.id}`">{{ article.name }}</a></strong>
        <button type="button" class="btn-close" @click="article = null"></button>
    </div>
</template>

<script>
export default {
    data() {
        return { article: null };
    },
    created() {
        window.Echo.channel('test').listen('NewArticleEvent', (data) => {
            this.article = data.article;
        });
    },
};
</script>