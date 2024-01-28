<template>
    <div>
        <input
            type="text"
            v-model="keyword"
            placeholder="Search job title, address or job position"
            v-on:keyup="SearchJobs"
            class="mr-3 form-control border px-4"
        />

        <div class="card-footer search-list" v-if="results.length">
            <div class="list-group search-list-inner">
                <a
                    :href="'/job/' + result.id + '/' + result.slug + '/'"
                    class="list-group-item list-group-item-action"
                    aria-current="true"
                    v-for="result in results"
                >
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">Job Title: {{ result.title }}</h5>
                    </div>
                    <small class="badge bg-success badge-primary"
                        >Job Position: {{ result.position }}</small
                    >
                    <p style="color: #111; font-size: 14px; margin-bottom: 0">
                        Job Address: {{ result.address }}
                    </p>
                </a>
            </div>
        </div>
    </div>
</template>
<style>
.list-group a:hover {
    background: #e9ecef !important;
}
</style>

<script>
import axios from "axios";

export default {
    mounted() {
        console.log("Component mounted.");
    },
    data() {
        return {
            keyword: "",
            results: [],
        };
    },
    methods: {
        SearchJobs() {
            this.results = [];
            if (this.keyword.length > 1) {
                axios
                    .get("/jobs/search", {
                        params: { keyword: this.keyword },
                    })
                    .then((response) => {
                        this.results = response.data;
                    });
            }
        },
    },
};
</script>
