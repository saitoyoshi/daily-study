#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,x;
  int a[107];
  scanf("%d",&n);
  for (int i = 0; i < n; i++) {
	scanf("%d", &a[i]);
  }
  scanf("%d",&x);
  for (int i = 0; i < n ; i++) {
	if (x == a[i]) {
		puts("Yes");return 0;
	}
  }
  puts("No");
  return 0;
}
