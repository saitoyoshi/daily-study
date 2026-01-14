#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int n,l,r;
  int x,y;
  int cnt = 0;
  scanf("%d %d %d",&n,&l,&r);
  for (int i = 0;i < n; i++) {
	scanf("%d %d", &x,&y);
	if (x <= l && r <= y) {
		cnt++;
	}
  }
  printf("%d\n",cnt);
  return 0;
}
