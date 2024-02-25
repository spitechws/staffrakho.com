<template>
    <div>
        <input
            type="text"
            name="keyword"
            v-model="keyword"
            placeholder="Role/Position"
            v-on:keyup="SearchJobs"
            class="mr-3 form-control border px-4"
        />

        <div class="card-footer search-list" v-if="results.length">
            <div class="list-group search-list-inner">
                <a
                    :href="'/job/'+ result.slug + '/'"
                    class="list-group-item list-group-item-action"
                    aria-current="true"
                    v-for="result in results"
                >
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1">{{ result.title }}</h5>
                    </div>
                    <small class="badge bg-success badge-primary">{{ result.position }}</small>
                    <p style="color: #111; font-size: 14px; margin-bottom: 0">{{ result.address }}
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
