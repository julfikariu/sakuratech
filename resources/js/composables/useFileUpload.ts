import { ref } from 'vue';
import axios from 'axios';
import { Toast } from './useToast';
import Swal from 'sweetalert2';

interface ExistingFile {
    id: number;
    file_name: string;
    url: string;
}

export function useFileUpload(initialFiles: ExistingFile[] = []) {
    const existingFiles = ref<ExistingFile[]>([...initialFiles]);

    const deleteAttachment = async (id: number) => {
        const result = await Swal.fire({
            title: 'Are you sure?',
            text: 'This will permanently delete the attachment.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!',
        });

        if (result.isConfirmed) {
            // Show loading state
            Swal.fire({
                title: 'Deleting...',
                text: 'Please wait while we delete the attachment.',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                },
            });

            try {
                await axios.delete(`/admin/attachments/${id}`);

                existingFiles.value = existingFiles.value.filter((file) => file.id !== id);

                Swal.close();
                Toast.fire({
                    icon: 'success',
                    title: 'Attachment deleted successfully',
                });
            } catch (error) {
                console.error('Error deleting attachment:', error);
                Swal.close();
                Toast.fire({
                    icon: 'error',
                    title: 'Failed to delete attachment',
                });
            }
        }
    };

    return {
        existingFiles,
        deleteAttachment
    };
}
