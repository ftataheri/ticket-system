const { createApp } = Vue;

createApp({
    data() {
        return {
            tickets: [],
            user: null,
            showCreateModal: false,

            form: {
                title: "",
                description: "",
                attachment: null,
            },
            fileNotification: {
                show: false,
                message: "",
            },

            notification: {
                show: false,
                message: "",
                type: "",
            },
        };
    },

    methods: {
        loadTickets() {
            const token = localStorage.getItem("token");

            axios
                .get("/api/tickets", {
                    headers: {
                        Authorization: `Bearer ${token}`,
                    },
                })
                .then((response) => {
                    this.tickets = response.data;
                });
        },

        approveTicket(ticketId) {
            const token = localStorage.getItem("token");

            axios
                .patch(
                    `/api/tickets/${ticketId}/approve`,
                    {},
                    {
                        headers: {
                            Authorization: `Bearer ${token}`,
                        },
                    },
                )
                .then(() => {
                    this.loadTickets();

                    if (this.user.role === "admin_level_1") {
                        this.showNotification(
                            "Ticket approved by Admin Level 1 and sent to Admin Level 2",
                            "success",
                        );
                    } else {
                        this.showNotification(
                            "Ticket approved and sent to webservice successfully",
                            "success",
                        );
                    }
                })
                .catch(() => {
                    this.showNotification(
                        "Ticket approval failed. Please try again.",
                        "error",
                    );
                });
        },

        rejectTicket(ticketId) {
            const token = localStorage.getItem("token");

            axios
                .patch(
                    `/api/tickets/${ticketId}/reject`,
                    {
                        reason: "Rejected by admin",
                    },
                    {
                        headers: {
                            Authorization: `Bearer ${token}`,
                        },
                    },
                )
                .then(() => {
                    this.loadTickets();

                    this.showNotification(
                        "Ticket rejected successfully",
                        "success",
                    );
                })
                .catch(() => {
                    this.showNotification("Ticket rejection failed", "error");
                });
        },

        handleFileUpload(event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const allowedTypes = [
                "application/pdf",
                "image/jpeg",
                "image/jpg",
                "image/png",
            ];

            if (!allowedTypes.includes(file.type)) {
                this.showFileError("Only PDF or image files are allowed");

                this.$refs.attachmentInput.value = "";

                this.form.attachment = null;

                return;
            }

            this.form.attachment = file;
        },

        createTicket() {
            const token = localStorage.getItem("token");

            if (!this.form.attachment) {
                this.showFileError("Attachment is required", "error");

                return;
            }

            const formData = new FormData();

            formData.append("title", this.form.title);

            formData.append("description", this.form.description);

            if (this.form.attachment) {
                formData.append("attachment", this.form.attachment);
            }

            axios
                .post("/api/tickets", formData, {
                    headers: {
                        Authorization: `Bearer ${token}`,
                        "Content-Type": "multipart/form-data",
                    },
                })
                .then(() => {
                    this.loadTickets();

                    this.form.title = "";

                    this.form.description = "";

                    this.form.attachment = null;

                    this.showCreateModal = false;

                    this.fileNotification.show = false;

                    this.fileNotification.message = "";

                    this.showNotification(
                        "Ticket created successfully and sent for review",
                        "success",
                    );
                })
                .catch(() => {
                    this.showNotification(
                        "Ticket creation failed. Please try again.",
                        "error",
                    );
                });
        },

        showFileError(message) {
            this.fileNotification.show = true;

            this.fileNotification.message = message;
        },

        showNotification(message, type = "success") {
            this.notification.show = true;

            this.notification.message = message;

            this.notification.type = type;

            setTimeout(() => {
                this.notification.show = false;
            }, 4000);
        },
        logout() {
            const token = localStorage.getItem("token");

            axios
                .post(
                    "/api/logout",
                    {},
                    {
                        headers: {
                            Authorization: `Bearer ${token}`,
                        },
                    },
                )
                .then(() => {
                    localStorage.removeItem("token");

                    window.location.href = "/login";
                })
                .catch((error) => {
                    console.log(error);

                    this.showNotification("Logout failed", "error");
                });
        },
    },

    mounted() {
        const token = localStorage.getItem("token");
        if (!token) {
            window.location.href = "/login";

            return;
        }
        axios
            .get("/api/me", {
                headers: {
                    Authorization: `Bearer ${token}`,
                },
            })
            .then((response) => {
                this.user = response.data;
            });

        this.loadTickets();
    },
}).mount("#app");
