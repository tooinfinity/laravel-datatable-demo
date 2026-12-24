import { Head, Link, router, usePage } from '@inertiajs/react';
import {
    DataTable,
    type DataTableResponse,
} from '@tooinfinity/laravel-datatable-react';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Card, CardContent } from '@/components/ui/card';
import Heading from '@/components/heading';
import { bulk } from '@/routes/users';
import { users } from '@/routes';

type PageProps = {
    users: DataTableResponse<UserRow>;
};

type UserRow = {
    id: number;
    name: string;
    email: string;
    role: string;
    email_verified_at: string | null;
    created_at: string;
};

type BulkActionContext = {
    selectedIds: string[];
    selectedCount: number;
    clearSelection: () => void;
};

export default function UsersIndex() {
    const { users: data } = usePage<PageProps>().props;

    const handleBulkDelete = (context: BulkActionContext) => (
        <Button
            type="button"
            variant="destructive"
            size="sm"
            onClick={() => {
                router.post(
                    bulk().url,
                    {
                        action: 'delete',
                        selected: context.selectedIds,
                    },
                    {
                        onSuccess: () => context.clearSelection(),
                    },
                );
            }}
        >
            Delete {context.selectedCount} selected
        </Button>
    );

    return (
        <>
            <Head title="Users" />

            <div className="space-y-6">
                <Heading
                    variant="small"
                    title="Users"
                    description="Server-side pagination, search, sorting, and column filters."
                />

                <Card className="border shadow-sm">
                    <CardContent className="p-0">
                        <div className="datatable-users p-4">
                            <DataTable
                                data={
                                    data as unknown as DataTableResponse<UserRow>
                                }
                                dataPropName="users"
                                rowKey={(row) => String(row.id)}
                                selection={
                                    {
                                        selectAllLabel: 'Select all users',
                                        selectRowLabel: (row: UserRow) =>
                                            `Select ${row.name}`,
                                    } as any
                                }
                                bulkActions={handleBulkDelete}
                                cells={{
                                    role: ({ getValue }) => {
                                        const role = String(getValue());
                                        return (
                                            <Badge
                                                variant={
                                                    role === 'admin'
                                                        ? 'destructive'
                                                        : 'secondary'
                                                }
                                            >
                                                {role.charAt(0).toUpperCase() +
                                                    role.slice(1)}
                                            </Badge>
                                        );
                                    },
                                    email_verified_at: ({ getValue }) => {
                                        const verified = getValue() !== null;
                                        return (
                                            <Badge
                                                variant={
                                                    verified
                                                        ? 'default'
                                                        : 'outline'
                                                }
                                            >
                                                {verified
                                                    ? 'Verified'
                                                    : 'Unverified'}
                                            </Badge>
                                        );
                                    },
                                }}
                                actions={({ row }) => (
                                    <Link
                                        href={`/users/${row.id}`}
                                        className="text-sm underline underline-offset-4"
                                    >
                                        Edit
                                    </Link>
                                )}
                            />
                        </div>
                    </CardContent>
                </Card>
            </div>
        </>
    );
}

UsersIndex.layout = {
    breadcrumbs: [
        {
            title: 'Users',
            href: users(),
        },
    ],
};
